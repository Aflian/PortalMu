<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Services\PublicCache;
use App\Services\RichTextSanitizer;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

class PublicPostController extends Controller
{
    public function __construct(private readonly RichTextSanitizer $richTextSanitizer) {}

    public function show(string $post): View
    {
        $article = Post::query()
            ->withoutGlobalScope('ortom')
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->with([
                'author:id,name,nbm',
                'ortom:id,name,code,badge_color',
                'category:id,name,slug',
                'tags:id,name,slug',
                'gallery:id,post_id,file_path,caption,sort_order',
            ])
            ->findOrFail(PublicCache::articleId($post));

        $relatedPosts = Post::query()
            ->withoutGlobalScope('ortom')
            ->where('id', '!=', $article->id)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->where(function ($query) use ($article): void {
                $query->where('category_id', $article->category_id)
                    ->orWhere('ortom_id', $article->ortom_id);

                if ($article->tags->isNotEmpty()) {
                    $query->orWhereHas('tags', fn ($tags) => $tags->whereIn('tags.id', $article->tags->modelKeys()));
                }
            })
            ->with(['ortom:id,name,code,badge_color', 'category:id,name', 'author:id,name'])
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get(['id', 'user_id', 'ortom_id', 'category_id', 'title', 'slug', 'excerpt', 'thumbnail_path', 'published_at']);

        $article->content = $this->richTextSanitizer->sanitize($article->content);
        $bufferedViews = (int) DB::table('post_view_counters')->where('post_id', $article->id)->value('views_count');
        $shareUrl = route('posts.show', $article->slug);

        return view('posts.show', [
            'post' => $article,
            'relatedPosts' => $relatedPosts,
            'viewsCount' => $article->views_count + $bufferedViews,
            'shareUrl' => $shareUrl,
            'shareText' => $article->title.' '.$shareUrl,
        ]);
    }
}
