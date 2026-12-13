<?php

namespace App\Http\Controllers;

use App\Models\MediaFile;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PostManagementController extends Controller
{
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->hasPermission('berita.buat'), 403);
        abort_unless($user->ortom_id !== null, 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('posts', 'slug')],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'content' => ['nullable', 'string'],
            'published_at' => ['nullable', 'date'],
            'intent' => ['required', Rule::in(['draft', 'submit'])],
        ]);

        $slug = $data['slug'] ?? str($data['title'])->slug()->toString();
        abort_if(Post::query()->where('slug', $slug)->exists(), 422, 'Slug sudah digunakan.');

        $user->posts()->create([
            'ortom_id' => $user->ortom_id,
            'title' => $data['title'],
            'slug' => $slug,
            'excerpt' => $data['excerpt'] ?? null,
            'content' => $data['content'] ?? null,
            'published_at' => $data['published_at'] ?? null,
            'status' => $data['intent'] === 'submit' ? 'pending' : 'draft',
        ]);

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
            'content' => ['nullable', 'string'],
            'intent' => ['required', Rule::in(['draft', 'submit'])],
        ]);

        $post->update([
            'title' => $data['title'],
            'slug' => $data['slug'],
            'excerpt' => $data['excerpt'] ?? null,
            'content' => $data['content'] ?? null,
            'status' => $data['intent'] === 'submit' ? 'pending' : 'draft',
        ]);

        return $request->expectsJson()
            ? response()->json(['message' => 'Berita diperbarui.'])
            : back()->with('status', 'Berita diperbarui.');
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

        return $request->expectsJson()
            ? response()->json(['message' => 'Keputusan moderasi disimpan.'])
            : back()->with('status', 'Keputusan moderasi disimpan.');
    }
}
