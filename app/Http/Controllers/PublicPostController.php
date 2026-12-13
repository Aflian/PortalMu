<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cache;

class PublicPostController extends Controller
{
    public function show(string $post): View
    {
        $article = Cache::remember("portal:post:{$post}", now()->addHour(), fn () => Post::query()
            ->where('slug', $post)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->with(['author:id,name,nbm', 'ortom:id,name,badge_color'])
            ->firstOrFail());

        return view('posts.show', ['post' => $article]);
    }
}
