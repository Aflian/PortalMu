<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MediaFile;
use App\Models\Ortom;
use App\Models\Post;
use App\Models\PostWorkflowLog;
use App\Models\Tag;
use App\Models\User;
use App\Notifications\PostModerated;
use App\Notifications\PostSubmittedForReview;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PostManagementController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->hasAnyPermission(['berita.buat', 'berita.moderasi', 'berita.ubah_ortom']), 403);

        $query = Post::query()->with(['category', 'tags', 'author', 'ortom'])->latest();
        if (! $user->hasPermission('berita.moderasi') && ! $user->hasPermission('berita.ubah_ortom')) {
            $query->where('user_id', $user->id);
        }
        $posts = $query->paginate(15)->withQueryString();
        $categories = Category::query()->orderBy('sort_order')->orderBy('name')->get();
        $tags = Tag::query()->orderBy('name')->get();
        $manageablePosts = Post::query()->withTrashed()->with('author')->whereIn('status', ['draft', 'revision'])->orderByDesc('updated_at')->paginate(10, ['*'], 'drafts_page');
        $reviewQueue = Post::query()->where('status', 'pending')->with(['author', 'ortom'])->orderBy('created_at')->paginate(10, ['*'], 'queue_page');
        $trashedPosts = Post::query()->withoutGlobalScope('ortom')->onlyTrashed()->with(['author', 'ortom'])->latest('deleted_at');
        if (! $user->hasPermission('berita.ubah_ortom') && $user->role?->name !== 'super-admin' && $user->role?->name !== 'editor-mpi') {
            $trashedPosts->where('ortom_id', $user->ortom_id);
        } elseif ($user->role?->name === 'admin-ortom') {
            $trashedPosts->where('ortom_id', $user->ortom_id);
        }
        $trashedPosts = $trashedPosts->paginate(10, ['*'], 'trashed_page');

        return view('manage.posts.index', compact('posts', 'categories', 'tags', 'manageablePosts', 'reviewQueue', 'trashedPosts', 'user'));
    }

    public function create(Request $request): View
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->hasPermission('berita.buat'), 403);

        return view('manage.posts.create', [
            'categories' => Category::query()->orderBy('sort_order')->orderBy('name')->get(),
            'tags' => Tag::query()->orderBy('name')->get(),
            'ortoms' => in_array($user->role?->name, ['super-admin', 'editor-mpi'], true)
                ? Ortom::query()->active()->orderBy('name')->get(['id', 'name'])
                : collect(),
        ]);
    }

    public function edit(Request $request, string $postId): View
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);
        $post = Post::withoutGlobalScope('ortom')->withTrashed()->findOrFail($postId);
        abort_unless(
            ($user->role?->name === 'admin-ortom' && $user->hasPermission('berita.ubah_ortom') && (int) $post->ortom_id === (int) $user->ortom_id)
            || ($user->hasPermission('berita.ubah_sendiri') && $post->user_id === $user->id && (int) $post->ortom_id === (int) $user->ortom_id),
            403,
        );
        abort_unless(in_array($post->status, ['draft', 'revision'], true) && ! $post->trashed(), 422);

        return view('manage.posts.edit', [
            'post' => $post->load('tags'),
            'categories' => Category::query()->orderBy('sort_order')->orderBy('name')->get(),
            'tags' => Tag::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->hasPermission('berita.buat'), 403);

        $isGlobal = in_array($user->role?->name, ['super-admin', 'editor-mpi'], true);
        $data = $request->validate([
            'ortom_id' => $isGlobal
                ? ['required', Rule::exists('ortoms', 'id')->where('is_active', true)]
                : ['nullable'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('posts', 'slug')],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'category_id' => ['required', 'exists:categories,id'],
            'tag_ids' => ['nullable', 'array'],
            'tag_ids.*' => ['integer', 'exists:tags,id'],
            'new_tags' => ['nullable', 'string', 'max:1000'],
            'content' => ['nullable', 'string', 'max:2000000'],
            'published_at' => ['nullable', 'date'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'intent' => ['required', Rule::in(['draft', 'submit'])],
        ]);

        $slug = $data['slug'] ?? str($data['title'])->slug()->toString();
        abort_if(Post::query()->where('slug', $slug)->exists(), 422, 'Slug sudah digunakan.');

        $thumbnailPath = $request->hasFile('thumbnail')
            ? $request->file('thumbnail')->store('posts', 'public')
            : null;

        $ortomId = $isGlobal ? (int) $data['ortom_id'] : (int) $user->ortom_id;
        abort_unless($ortomId > 0, 403);

        $post = $user->posts()->create([
            'ortom_id' => $ortomId,
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'slug' => $slug,
            'excerpt' => $data['excerpt'] ?? null,
            'content' => strip_tags($data['content'] ?? ''),
            'thumbnail_path' => $thumbnailPath,
            'published_at' => ($data['intent'] === 'submit' && ($data['published_at'] ?? null)) ? $data['published_at'] : ($data['published_at'] ?? null),
            'status' => $data['intent'] === 'submit' ? 'pending' : 'draft',
        ]);
        $tagIds = $data['tag_ids'] ?? [];
        $tagIds = array_values(array_unique(array_merge($tagIds, $this->createTagsFromText($data['new_tags'] ?? null))));
        $post->tags()->sync($tagIds);

        // Kirim notifikasi dan catat transisi awal ketika naskah diajukan ke redaksi.
        if ($data['intent'] === 'submit') {
            PostWorkflowLog::query()->create([
                'post_id' => $post->id,
                'user_id' => $user->id,
                'from_status' => 'draft',
                'to_status' => 'pending',
            ]);

            $editors = User::query()
                ->whereHas('role', fn ($q) => $q->where('name', 'editor-mpi'))
                ->get();
            foreach ($editors as $editor) {
                $editor->notify(new PostSubmittedForReview($post));
            }
        }

        return $request->expectsJson()
            ? response()->json(['message' => 'Berita tersimpan.', 'slug' => $slug], 201)
            : back()->with('status', 'Berita tersimpan.');
    }

    public function update(Request $request, string $postId): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);
        $post = Post::withoutGlobalScope('ortom')->findOrFail($postId);
        if ($user->role?->name === 'admin-ortom') {
            abort_unless($user->hasPermission('berita.ubah_ortom') && (int) $post->ortom_id === (int) $user->ortom_id, 403);
        } else {
            abort_unless($user->hasPermission('berita.ubah_sendiri') && $post->user_id === $user->id && (int) $post->ortom_id === (int) $user->ortom_id, 403);
        }
        abort_unless(in_array($post->status, ['draft', 'revision'], true), 422);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('posts', 'slug')->ignore($post->id)],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'category_id' => ['sometimes', 'required', 'exists:categories,id'],
            'tag_ids' => ['sometimes', 'array'],
            'tag_ids.*' => ['integer', 'exists:tags,id'],
            'new_tags' => ['nullable', 'string', 'max:1000'],
            'content' => ['nullable', 'string', 'max:2000000'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'intent' => ['required', Rule::in(['draft', 'submit'])],
            'published_at' => ['nullable', 'date'],
        ]);

        $update = [
            'title' => $data['title'],
            'slug' => $data['slug'],
            'excerpt' => $data['excerpt'] ?? null,
            'content' => strip_tags($data['content'] ?? ''),
            'status' => $data['intent'] === 'submit' ? 'pending' : 'draft',
        ];
        if (isset($data['category_id'])) {
            $update['category_id'] = $data['category_id'];
        }
        if ($data['intent'] === 'submit' && isset($data['published_at'])) {
            $update['published_at'] = $data['published_at'];
        } elseif ($data['intent'] !== 'submit' && isset($data['published_at'])) {
            $update['published_at'] = null;
        }
        $oldThumbnail = $post->thumbnail_path;
        if ($request->hasFile('thumbnail')) {
            $update['thumbnail_path'] = $request->file('thumbnail')->store('posts', 'public');
        }
        $post->update($update);
        if (array_key_exists('tag_ids', $data) || array_key_exists('new_tags', $data)) {
            $tagIds = $data['tag_ids'] ?? [];
            $tagIds = array_values(array_unique(array_merge($tagIds, $this->createTagsFromText($data['new_tags'] ?? null))));
            $post->tags()->sync($tagIds);
        }
        if ($request->hasFile('thumbnail') && $oldThumbnail) {
            Storage::delete(MediaFile::normalizePath($oldThumbnail));
        }

        return $request->expectsJson()
            ? response()->json(['message' => 'Berita diperbarui.'])
            : back()->with('status', 'Berita diperbarui.');
    }

    /** @return array<int, int> */
    private function createTagsFromText(?string $text): array
    {
        if (! $text) {
            return [];
        }

        $ids = [];
        foreach (preg_split('/[,;]+/', $text) ?: [] as $name) {
            $name = trim($name);
            if ($name === '') {
                continue;
            }
            $name = Str::limit($name, 80, '');

            $tag = Tag::query()->whereRaw('LOWER(name) = ?', [Str::lower($name)])->first();
            if (! $tag) {
                $baseSlug = Str::slug($name) ?: 'tag';
                $slug = $baseSlug;
                $suffix = 2;
                while (Tag::query()->where('slug', $slug)->exists()) {
                    $slug = $baseSlug.'-'.$suffix;
                    $suffix++;
                }
                $tag = Tag::query()->create(['name' => $name, 'slug' => $slug]);
                Cache::forget('portal:tags:popular');
            }

            $ids[] = (int) $tag->id;
        }

        return $ids;
    }

    public function destroy(Request $request, string $postId): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->hasPermission('berita.hapus'), 403);
        $post = Post::withoutGlobalScope('ortom')->findOrFail($postId);
        abort_unless(
            ($user->role?->name === 'kontributor' && $post->user_id === $user->id && $post->ortom_id === $user->ortom_id)
            || ($user->role?->name === 'admin-ortom' && $post->ortom_id === $user->ortom_id)
            || in_array($user->role?->name, ['super-admin', 'editor-mpi'], true),
            403,
        );

        $post->delete();

        return $request->expectsJson()
            ? response()->json(['message' => 'Berita masuk ke tempat sampah.'])
            : back()->with('status', 'Berita masuk ke tempat sampah.');
    }

    public function restore(Request $request, string $post): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->hasPermission('berita.hapus'), 403);
        $postModel = Post::withoutGlobalScope('ortom')->onlyTrashed()->findOrFail($post);
        abort_unless(in_array($user->role?->name, ['super-admin', 'editor-mpi'], true) || ((int) $postModel->ortom_id === (int) $user->ortom_id && $user->hasPermission('berita.ubah_ortom')), 403);
        abort_if($postModel->deleted_at?->lt(now()->subDays(14)), 410);
        $postModel->restore();

        return $request->expectsJson()
            ? response()->json(['message' => 'Berita dipulihkan.'])
            : back()->with('status', 'Berita dipulihkan.');
    }

    public function forceDelete(Request $request, string $post): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->hasPermission('berita.hapus'), 403);
        abort_unless(in_array($user->role?->name, ['super-admin', 'editor-mpi'], true), 403);
        $postModel = Post::withoutGlobalScope('ortom')->onlyTrashed()->findOrFail($post);
        abort_if($postModel->deleted_at?->gt(now()->subDays(14)), 409);
        foreach ($postModel->media as $media) {
            $media->deleteFile();
            $media->delete();
        }
        if ($postModel->thumbnail_path) {
            Storage::delete(MediaFile::normalizePath($postModel->thumbnail_path));
        }
        $postModel->forceDelete();

        return $request->expectsJson()
            ? response()->json(['message' => 'Berita dihapus permanen.'])
            : back()->with('status', 'Berita dihapus permanen.');
    }

    public function review(Request $request, Post $post): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->hasPermission('berita.moderasi'), 403);
        abort_unless($post->status === 'pending', 422);

        $data = $request->validate([
            'decision' => ['required', Rule::in(['published', 'revision', 'rejected'])],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $post->update([
            'status' => $data['decision'],
            'published_at' => $data['decision'] === 'published' ? ($post->published_at ?? now()) : $post->published_at,
            'rejection_reason' => in_array($data['decision'], ['revision', 'rejected'], true) ? ($data['note'] ?? null) : null,
            'reviewed_by' => $user->id,
        ]);

        // Catatan ditautkan ke PostWorkflowLog oleh event updated model.

        // Send notification to the author
        $post->author->notify(new PostModerated($post, $data['decision'], $data['note'] ?? null));

        return $request->expectsJson()
            ? response()->json(['message' => 'Keputusan moderasi disimpan.'])
            : back()->with('status', 'Keputusan moderasi disimpan.');
    }
}
