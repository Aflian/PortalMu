<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PostViewController extends Controller
{
    public function store(Request $request, string $post): JsonResponse
    {
        $article = Post::query()
            ->withoutGlobalScope('ortom')
            ->whereKey($post)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->firstOrFail();

        $ipHash = hash_hmac('sha256', (string) $request->ip(), (string) config('app.key'));
        DB::table('post_view_guards')->where('post_id', $article->id)->where('ip_hash', $ipHash)->where('expires_at', '<=', now())->delete();
        $inserted = DB::table('post_view_guards')->insertOrIgnore([
            'post_id' => $article->id,
            'ip_hash' => $ipHash,
            'expires_at' => now()->addMinutes(15),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($inserted === 1) {
            DB::table('post_view_counters')->upsert(
                [['post_id' => $article->id, 'views_count' => 1, 'created_at' => now(), 'updated_at' => now()]],
                ['post_id'],
                ['views_count' => DB::raw('views_count + 1'), 'updated_at' => now()],
            );
        }

        return response()->json(['counted' => $inserted === 1]);
    }
}
