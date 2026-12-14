<?php

namespace App\Http\Controllers;

use App\Models\Ortom;
use App\Models\Post;
use App\Services\PublicCache;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicChannelController extends Controller
{
    public function show(Request $request, string $ortom): View
    {
        $channel = Ortom::query()->active()->where('code', $ortom)->firstOrFail();

        $posts = $request->filled('cursor')
            ? Post::query()
                ->withoutGlobalScope('ortom')
                ->where('ortom_id', $channel->id)
                ->where('status', 'published')
                ->whereNotNull('published_at')
                ->where('published_at', '<=', now())
                ->with(['author:id,name', 'category:id,name', 'ortom:id,name,code,badge_color'])
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->cursorPaginate(12)
                ->withQueryString()
            : PublicCache::paginatePosts(PublicCache::channelPostIds($channel->id), 12);

        return view('channels.show', [
            'channel' => $channel,
            'posts' => $posts,
        ]);
    }
}
