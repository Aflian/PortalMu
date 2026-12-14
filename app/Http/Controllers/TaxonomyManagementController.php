<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TaxonomyManagementController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->hasPermission('kategori.kelola'), 403);

        return view('manage.taxonomies.index', [
            'categories' => Category::query()->orderBy('sort_order')->orderBy('name')->get(),
            'tags' => Tag::query()->orderBy('name')->get(),
        ]);
    }

    public function storeCategory(Request $request): JsonResponse|RedirectResponse
    {
        abort_unless($request->user()->hasPermission('kategori.kelola'), 403);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')],
            'slug' => ['nullable', 'string', 'max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('categories', 'slug')],
            'description' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ]);

        $category = Category::query()->create([
            'name' => $data['name'],
            'slug' => $data['slug'] ?? Str::slug($data['name']),
            'description' => $data['description'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
        ]);
        Cache::forget('portal:categories');
        Cache::forget('portal:home');

        return $request->expectsJson()
            ? response()->json(['id' => $category->id, 'message' => 'Kategori dibuat.'], 201)
            : back()->with('status', 'Kategori dibuat.');
    }

    public function updateCategory(Request $request, Category $category): JsonResponse|RedirectResponse
    {
        abort_unless($request->user()->hasPermission('kategori.kelola'), 403);
        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category->id)],
            'slug' => ['sometimes', 'required', 'string', 'max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('categories', 'slug')->ignore($category->id)],
            'description' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'sort_order' => ['sometimes', 'integer', 'min:0', 'max:65535'],
        ]);
        if (isset($data['name']) && ! isset($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        $category->update($data);
        Cache::forget('portal:categories');
        Cache::forget('portal:home');

        return $request->expectsJson()
            ? response()->json(['message' => 'Kategori diperbarui.'])
            : back()->with('status', 'Kategori diperbarui.');
    }

    public function destroyCategory(Request $request, Category $category): JsonResponse|RedirectResponse
    {
        abort_unless($request->user()->hasPermission('kategori.kelola'), 403);
        abort_if($category->posts()->exists(), 409, 'Kategori masih digunakan oleh berita.');
        $category->delete();
        Cache::forget('portal:categories');
        Cache::forget('portal:home');

        return $request->expectsJson()
            ? response()->json(['message' => 'Kategori dihapus.'])
            : back()->with('status', 'Kategori dihapus.');
    }

    public function storeTag(Request $request): JsonResponse|RedirectResponse
    {
        abort_unless($request->user()->hasPermission('kategori.kelola'), 403);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('tags', 'name')],
            'slug' => ['nullable', 'string', 'max:100', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('tags', 'slug')],
        ]);
        $tag = Tag::query()->create(['name' => $data['name'], 'slug' => $data['slug'] ?? Str::slug($data['name'])]);
        Cache::forget('portal:tags:popular');

        return $request->expectsJson()
            ? response()->json(['id' => $tag->id, 'message' => 'Tag dibuat.'], 201)
            : back()->with('status', 'Tag dibuat.');
    }

    public function updateTag(Request $request, Tag $tag): JsonResponse|RedirectResponse
    {
        abort_unless($request->user()->hasPermission('kategori.kelola'), 403);
        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:80', Rule::unique('tags', 'name')->ignore($tag->id)],
            'slug' => ['sometimes', 'required', 'string', 'max:100', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('tags', 'slug')->ignore($tag->id)],
        ]);
        if (isset($data['name']) && ! isset($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        $tag->update($data);
        Cache::forget('portal:tags:popular');

        return $request->expectsJson()
            ? response()->json(['message' => 'Tag diperbarui.'])
            : back()->with('status', 'Tag diperbarui.');
    }

    public function destroyTag(Request $request, Tag $tag): JsonResponse|RedirectResponse
    {
        abort_unless($request->user()->hasPermission('kategori.kelola'), 403);
        abort_if($tag->posts()->exists(), 409, 'Tag masih digunakan oleh berita.');
        $tag->delete();
        Cache::forget('portal:tags:popular');

        return $request->expectsJson()
            ? response()->json(['message' => 'Tag dihapus.'])
            : back()->with('status', 'Tag dihapus.');
    }

    public function categoryArchive(Request $request, string $slug): View
    {
        return $this->archives($request, 'category', $slug);
    }

    public function tagArchive(Request $request, string $slug): View
    {
        return $this->archives($request, 'tag', $slug);
    }

    public function archives(Request $request, string $type, string $slug): View
    {
        abort_unless(in_array($type, ['category', 'tag'], true), 404);

        $taxonomy = $type === 'category'
            ? Category::query()->where('slug', $slug)->firstOrFail()
            : Tag::query()->where('slug', $slug)->firstOrFail();
        $postsQuery = Post::query()
            ->withoutGlobalScope('ortom')
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->with(['author:id,name', 'ortom:id,name,code,badge_color'])
            ->select(['id', 'user_id', 'ortom_id', 'category_id', 'title', 'slug', 'excerpt', 'thumbnail_path', 'published_at']);
        $type === 'category'
            ? $postsQuery->where('category_id', $taxonomy->id)
            : $postsQuery->whereHas('tags', fn ($query) => $query->where('tags.id', $taxonomy->id));

        $posts = $postsQuery->orderByDesc('published_at')->orderByDesc('id')->cursorPaginate(15);

        return view('posts.archive', compact('posts', 'taxonomy', 'type'));
    }
}
