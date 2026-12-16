<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MediaFile;
use App\Models\Ortom;
use App\Models\Post;
use App\Models\PostMedia;
use App\Models\PostWorkflowLog;
use App\Models\Tag;
use App\Models\User;
use App\Notifications\PostModerated;
use App\Notifications\PostSubmittedForReview;
use App\Services\ImageService;
use App\Services\RichTextSanitizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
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
            in_array($user->role?->name, ['super-admin', 'editor-mpi'], true)
            || ($user->role?->name === 'admin-ortom' && $user->hasPermission('berita.ubah_ortom') && (int) $post->ortom_id === (int) $user->ortom_id)
            || ($user->hasPermission('berita.ubah_sendiri') && $post->user_id === $user->id && (int) $post->ortom_id === (int) $user->ortom_id),
            403,
        );
        $canEditPublished = in_array($user->role?->name, ['super-admin', 'editor-mpi'], true)
            || ($user->role?->name === 'admin-ortom' && $user->hasPermission('berita.ubah_ortom'));
        abort_unless(! $post->trashed() && ($post->status !== 'published' || $canEditPublished), 422);

        return view('manage.posts.edit', [
            'post' => $post->load('tags'),
            'categories' => Category::query()->orderBy('sort_order')->orderBy('name')->get(),
            'tags' => Tag::query()->orderBy('name')->get(),
        ]);
    }

    private function guardOversizedUploads(Request $request): void
    {
        $candidates = [];
        if ($request->file('thumbnail') !== null) {
            $candidates['thumbnail'] = $request->file('thumbnail');
        }
        $gallery = $request->file('gallery_images', []);
        $gallery = is_array($gallery) ? $gallery : [$gallery];
        foreach ($gallery as $index => $file) {
            $candidates["gallery_images.$index"] = $file;
        }

        $limit = ini_get('upload_max_filesize') ?: '2M';
        $errors = [];
        foreach ($candidates as $field => $file) {
            if (in_array($file->getError(), [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
                $errors[$field] = "Ukuran berkas melebihi batas server (maksimal $limit per berkas). Kompres gambar lalu unggah ulang.";
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }

    public function store(Request $request, RichTextSanitizer $sanitizer, ImageService $imageService): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->hasPermission('berita.buat'), 403);

        $this->guardOversizedUploads($request);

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
            'gallery_images' => ['nullable', 'array', 'max:10'],
            'gallery_images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'gallery_captions' => ['nullable', 'array', 'max:10'],
            'gallery_captions.*' => ['nullable', 'string', 'max:255'],
            'intent' => ['required', Rule::in(['draft', 'submit'])],
        ]);

        $slug = $data['slug'] ?? str($data['title'])->slug()->toString();
        abort_if(Post::query()->where('slug', $slug)->exists(), 422, 'Slug sudah digunakan.');

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            try {
                $thumbnailPath = $imageService->uploadAndProcess($request->file('thumbnail'), 'posts', 1200, 80);
            } catch (\RuntimeException|\InvalidArgumentException $exception) {
                throw ValidationException::withMessages([
                    'thumbnail' => $exception->getMessage(),
                ]);
            }
        }

        $ortomId = $isGlobal ? (int) $data['ortom_id'] : (int) $user->ortom_id;
        abort_unless($ortomId > 0, 403);

        $post = $user->posts()->create([
            'ortom_id' => $ortomId,
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'slug' => $slug,
            'excerpt' => $data['excerpt'] ?? null,
            'content' => $sanitizer->sanitize($data['content'] ?? null),
            'thumbnail_path' => $thumbnailPath,
            'published_at' => $this->scheduledAt($data['published_at'] ?? null),
            'status' => $data['intent'] === 'submit' ? 'pending' : 'draft',
        ]);
        if ($thumbnailPath) {
            MediaFile::query()->create([
                'post_id' => $post->id,
                'user_id' => $user->id,
                'file_path' => $thumbnailPath,
                'mime_type' => 'image/webp',
                'size_bytes' => Storage::disk('public')->size($thumbnailPath),
                'is_committed' => true,
            ]);
        }

        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $index => $galleryImage) {
                try {
                    $galleryPath = $imageService->uploadAndProcess($galleryImage, 'posts/gallery', 1200, 80);
                } catch (\RuntimeException|\InvalidArgumentException $exception) {
                    throw ValidationException::withMessages([
                        'gallery_images' => $exception->getMessage(),
                    ]);
                }

                $postMedia = PostMedia::query()->create([
                    'post_id' => $post->id,
                    'file_path' => $galleryPath,
                    'caption' => $data['gallery_captions'][$index] ?? null,
                    'file_size' => Storage::disk('public')->size($galleryPath),
                    'sort_order' => $index,
                ]);
                MediaFile::query()->create([
                    'post_id' => $post->id,
                    'user_id' => $user->id,
                    'file_path' => $galleryPath,
                    'mime_type' => 'image/webp',
                    'size_bytes' => $postMedia->file_size,
                    'is_committed' => true,
                ]);
            }
        }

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

    public function update(Request $request, RichTextSanitizer $sanitizer, ImageService $imageService, string $postId): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);
        $post = Post::withoutGlobalScope('ortom')->findOrFail($postId);
        if (in_array($user->role?->name, ['super-admin', 'editor-mpi'], true)) {
            // Role lintas Ortom dapat mengubah naskah yang dapat diaksesnya.
        } elseif ($user->role?->name === 'admin-ortom') {
            abort_unless($user->hasPermission('berita.ubah_ortom') && (int) $post->ortom_id === (int) $user->ortom_id, 403);
        } else {
            abort_unless($user->hasPermission('berita.ubah_sendiri') && $post->user_id === $user->id && (int) $post->ortom_id === (int) $user->ortom_id, 403);
        }
        $canEditPublished = in_array($user->role?->name, ['super-admin', 'editor-mpi'], true)
            || ($user->role?->name === 'admin-ortom' && $user->hasPermission('berita.ubah_ortom'));
        abort_unless($post->status !== 'published' || $canEditPublished, 422);

        $this->guardOversizedUploads($request);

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
            'gallery_images' => ['nullable', 'array', 'max:10'],
            'gallery_images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'gallery_captions' => ['nullable', 'array', 'max:10'],
            'gallery_captions.*' => ['nullable', 'string', 'max:255'],
            'delete_gallery_ids' => ['nullable', 'array'],
            'delete_gallery_ids.*' => ['integer', 'exists:post_media,id'],
            'intent' => ['required', Rule::in(['draft', 'submit'])],
            'published_at' => ['nullable', 'date'],
        ]);

        $update = [
            'title' => $data['title'],
            'slug' => $data['slug'],
            'excerpt' => $data['excerpt'] ?? null,
            'content' => $sanitizer->sanitize($data['content'] ?? null),
            'status' => $post->status === 'published' ? 'published' : ($data['intent'] === 'submit' ? 'pending' : 'draft'),
        ];
        if (isset($data['category_id'])) {
            $update['category_id'] = $data['category_id'];
        }
        if ($data['intent'] === 'submit' && isset($data['published_at'])) {
            $update['published_at'] = $this->scheduledAt($data['published_at']);
        } elseif ($post->status !== 'published' && $data['intent'] !== 'submit' && isset($data['published_at'])) {
            $update['published_at'] = null;
        }
        $oldThumbnail = $post->thumbnail_path;
        $newThumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            try {
                $newThumbnailPath = $imageService->uploadAndProcess($request->file('thumbnail'), 'posts', 1200, 80);
            } catch (\RuntimeException|\InvalidArgumentException $exception) {
                throw ValidationException::withMessages([
                    'thumbnail' => $exception->getMessage(),
                ]);
            }
            $update['thumbnail_path'] = $newThumbnailPath;
        }
        $post->update($update);

        foreach ($data['delete_gallery_ids'] ?? [] as $galleryId) {
            $gallery = PostMedia::query()->whereKey((int) $galleryId)->where('post_id', $post->id)->first();
            if ($gallery) {
                Storage::disk('public')->delete(PostMedia::normalizePath($gallery->file_path));
                MediaFile::query()->where('post_id', $post->id)->where('file_path', $gallery->file_path)->delete();
                $gallery->delete();
            }
        }

        if ($request->hasFile('gallery_images')) {
            $sortOffset = (int) $post->gallery()->count();
            foreach ($request->file('gallery_images') as $index => $galleryImage) {
                try {
                    $galleryPath = $imageService->uploadAndProcess($galleryImage, 'posts/gallery', 1200, 80);
                } catch (\RuntimeException|\InvalidArgumentException $exception) {
                    throw ValidationException::withMessages([
                        'gallery_images' => $exception->getMessage(),
                    ]);
                }

                $fileSize = Storage::disk('public')->size($galleryPath);
                PostMedia::query()->create([
                    'post_id' => $post->id,
                    'file_path' => $galleryPath,
                    'caption' => $data['gallery_captions'][$index] ?? null,
                    'file_size' => $fileSize,
                    'sort_order' => $sortOffset + $index,
                ]);
                MediaFile::query()->create([
                    'post_id' => $post->id,
                    'user_id' => $user->id,
                    'file_path' => $galleryPath,
                    'mime_type' => 'image/webp',
                    'size_bytes' => $fileSize,
                    'is_committed' => true,
                ]);
            }
        }

        if (array_key_exists('tag_ids', $data) || array_key_exists('new_tags', $data)) {
            $tagIds = $data['tag_ids'] ?? [];
            $tagIds = array_values(array_unique(array_merge($tagIds, $this->createTagsFromText($data['new_tags'] ?? null))));
            $post->tags()->sync($tagIds);
        }
        if ($newThumbnailPath) {
            MediaFile::query()->create([
                'post_id' => $post->id,
                'user_id' => $user->id,
                'file_path' => $newThumbnailPath,
                'mime_type' => 'image/webp',
                'size_bytes' => Storage::disk('public')->size($newThumbnailPath),
                'is_committed' => true,
            ]);

            if ($oldThumbnail) {
                Storage::disk('public')->delete(MediaFile::normalizePath($oldThumbnail));
                MediaFile::query()->where('post_id', $post->id)->where('file_path', $oldThumbnail)->delete();
            }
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
        foreach ($postModel->gallery as $media) {
            $media->deleteFile();
            $media->delete();
        }
        if ($postModel->thumbnail_path) {
            Storage::disk('public')->delete(MediaFile::normalizePath($postModel->thumbnail_path));
        }
        MediaFile::query()->where('post_id', $postModel->id)->delete();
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

    private function scheduledAt(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return Carbon::parse($value, 'Asia/Jakarta')->timezone('UTC')->format('Y-m-d H:i:s');
    }
}
