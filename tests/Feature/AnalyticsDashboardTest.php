<?php

use App\Models\Ortom;
use App\Models\Post;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Str;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

function makePublishedPost(int $ortomId, int $userId, string $title, int $views, string $publishedAt): Post
{
    return Post::query()->withoutGlobalScope('ortom')->create([
        'user_id' => $userId,
        'ortom_id' => $ortomId,
        'title' => $title,
        'slug' => Str::slug($title).'-'.Str::random(5),
        'excerpt' => 'Ringkasan',
        'content' => '<p>Konten</p>',
        'status' => 'published',
        'published_at' => $publishedAt,
        'views_count' => $views,
    ]);
}

it('shows analytics report for editor and exports csv', function () {
    $editor = User::query()->where('email', 'editor@example.com')->firstOrFail();
    $pcm = Ortom::query()->where('code', 'PCM')->firstOrFail();
    $pm = Ortom::query()->where('code', 'PM')->firstOrFail();
    $author = $editor->id;
    $month = now()->startOfMonth();

    makePublishedPost($pcm->id, $author, 'Berita PCM A', 20, $month->copy()->addDay()->toDateTimeString());
    makePublishedPost($pcm->id, $author, 'Berita PCM B', 30, $month->copy()->addDays(2)->toDateTimeString());
    makePublishedPost($pm->id, $author, 'Berita PM A', 7, $month->copy()->addDay()->toDateTimeString());

    $from = $month->format('Y-m');
    $to = $month->format('Y-m');

    $this->actingAs($editor)
        ->get(route('manage.analytics.index', ['from' => $from, 'to' => $to]))
        ->assertOk()
        ->assertSee('Keaktifan publikasi Ortom')
        ->assertSee('PCM Bangkinang Kota')
        ->assertSee('Pemuda Muhammadiyah');

    $response = $this->actingAs($editor)
        ->get(route('manage.analytics.export', ['from' => $from, 'to' => $to]))
        ->assertOk();

    expect($response->headers->get('content-type'))->toContain('text/csv');
    $content = $response->streamedContent();
    expect($content)->toContain('PCM Bangkinang Kota');
    expect($content)->toContain('Pemuda Muhammadiyah');
});

it('scopes analytics to admin ortom unit', function () {
    $pcm = Ortom::query()->where('code', 'PCM')->firstOrFail();
    $pm = Ortom::query()->where('code', 'PM')->firstOrFail();
    $adminPm = User::factory()->create([
        'role_id' => Role::query()->where('name', 'admin-ortom')->value('id'),
        'ortom_id' => $pm->id,
        'is_active' => true,
    ]);
    $author = User::query()->where('email', 'superadmin@example.com')->value('id');

    makePublishedPost($pcm->id, $author, 'PCM Only', 99, now()->toDateTimeString());
    makePublishedPost($pm->id, $author, 'PM Only', 5, now()->toDateTimeString());

    $this->actingAs($adminPm)
        ->get(route('manage.analytics.index', ['from' => now()->format('Y-m'), 'to' => now()->format('Y-m')]))
        ->assertOk()
        ->assertSee('Pemuda Muhammadiyah')
        ->assertDontSee('PCM Bangkinang Kota');
});
