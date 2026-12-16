<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PostViewController extends Controller
{
    private const STREAM_EVENT_VERSION = 1;

    private const STREAM_MAX_SECONDS = 25;

    private const STREAM_TICK_SECONDS = 5;

    public function stream(string $post): StreamedResponse
    {
        $postId = Post::query()
            ->withoutGlobalScope('ortom')
            ->whereKey($post)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->firstOrFail(['id'])
            ->id;

        $response = new StreamedResponse(function () use ($postId): void {
            @set_time_limit(70);
            ignore_user_abort(false);

            $start = time();
            $lastTotal = null;

            while (true) {
                $total = $this->totalViews($postId);

                if ($total !== $lastTotal) {
                    $this->sendEvent($postId, $total);
                    $lastTotal = $total;
                } else {
                    echo ": ping\n\n";
                }

                while (ob_get_level() > 0) {
                    ob_end_flush();
                }
                flush();

                if (connection_aborted() || (time() - $start) >= self::STREAM_MAX_SECONDS) {
                    return;
                }

                sleep(self::STREAM_TICK_SECONDS);
            }
        });

        $response->headers->set('Content-Type', 'text/event-stream; charset=UTF-8');
        $response->headers->set('Cache-Control', 'no-cache');
        $response->headers->set('X-Accel-Buffering', 'no');

        return $response;
    }

    private function totalViews(int $postId): int
    {
        return (int) Post::query()->withoutGlobalScope('ortom')->whereKey($postId)->value('views_count')
            + (int) DB::table('post_view_counters')->where('post_id', $postId)->value('views_count');
    }

    private function sendEvent(int $postId, int $total): void
    {
        echo 'retry: 3000'."\n";
        echo 'event: views'."\n";
        echo 'data: '.json_encode([
            'type' => 'post.views',
            'v' => self::STREAM_EVENT_VERSION,
            'post_id' => $postId,
            'total' => $total,
            'sent_at' => now()->toIso8601String(),
        ], JSON_UNESCAPED_SLASHES)."\n\n";
    }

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
