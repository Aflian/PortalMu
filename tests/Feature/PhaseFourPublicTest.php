<?php

use App\Models\AumLocation;
use App\Models\Document;
use App\Models\Event;
use App\Models\Ortom;
use App\Models\Post;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

it('returns only verified AUM in geojson and invalidates cache on verification', function () {
    $admin = User::query()->where('email', 'superadmin@example.com')->firstOrFail();
    $ortom = Ortom::query()->where('code', 'PCM')->firstOrFail();

    AumLocation::query()->create([
        'ortom_id' => $ortom->id,
        'name' => 'Masjid Belum Verifikasi',
        'slug' => 'masjid-belum-verifikasi',
        'aum_category' => 'masjid',
        'kelurahan' => 'Langgini',
        'latitude' => '0.34000000',
        'longitude' => '101.02000000',
        'is_verified' => false,
        'created_by' => $admin->id,
    ]);

    $verified = AumLocation::query()->create([
        'ortom_id' => $ortom->id,
        'name' => 'Masjid Taqwa',
        'slug' => 'masjid-taqwa',
        'aum_category' => 'masjid',
        'kelurahan' => 'Langgini',
        'latitude' => '0.34100000',
        'longitude' => '101.02100000',
        'is_verified' => true,
        'verified_by' => $admin->id,
        'verified_at' => now(),
        'created_by' => $admin->id,
    ]);

    $this->getJson(route('public.map.geojson'))
        ->assertOk()
        ->assertJsonCount(1, 'features')
        ->assertJsonPath('features.0.properties.name', 'Masjid Taqwa');

    expect(Cache::has('portal:map:geojson'))->toBeTrue();

    $verified->update(['name' => 'Masjid Taqwa Baru']);
    expect(Cache::has('portal:map:geojson'))->toBeFalse();
});

it('shows upcoming published agenda and hides unpublished ones', function () {
    $admin = User::query()->where('email', 'superadmin@example.com')->firstOrFail();
    $ortom = Ortom::query()->where('code', 'PCM')->firstOrFail();

    Event::query()->create([
        'ortom_id' => $ortom->id,
        'title' => 'Kajian Ahad Pagi',
        'slug' => 'kajian-ahad-pagi',
        'event_type' => 'pengajian',
        'location_name' => 'Masjid Taqwa',
        'start_time' => now()->addDay(),
        'is_published' => true,
        'created_by' => $admin->id,
    ]);
    Event::query()->create([
        'ortom_id' => $ortom->id,
        'title' => 'Agenda Rahasia',
        'slug' => 'agenda-rahasia',
        'event_type' => 'musyawarah',
        'location_name' => 'Sekretariat',
        'start_time' => now()->addDay(),
        'is_published' => false,
        'created_by' => $admin->id,
    ]);

    $this->get(route('public.agenda'))
        ->assertOk()
        ->assertSee('Kalender kegiatan cabang')
        ->assertSee('Daftar agenda')
        ->assertSee('Kajian Ahad Pagi')
        ->assertDontSee('Agenda Rahasia');

    $this->get(route('public.agenda', ['month' => now()->addMonth()->format('Y-m')]))
        ->assertOk()
        ->assertSee(now()->addMonth()->translatedFormat('F Y'));
});

it('lists published documents and serves download with buffered counter', function () {
    Storage::fake('public');
    $admin = User::query()->where('email', 'superadmin@example.com')->firstOrFail();
    $path = 'documents/edaran.pdf';
    Storage::disk('public')->put($path, '%PDF-1.4 test');

    $document = Document::query()->create([
        'user_id' => $admin->id,
        'created_by' => $admin->id,
        'title' => 'Surat Edaran Ramadhan',
        'slug' => 'surat-edaran-ramadhan',
        'category' => 'Surat Edaran',
        'description' => 'Panduan kegiatan Ramadhan.',
        'file_path' => $path,
        'file_name' => 'edaran.pdf',
        'mime_type' => 'application/pdf',
        'file_size' => 100,
        'is_published' => true,
        'published_at' => now(),
    ]);

    $this->get(route('public.documents'))
        ->assertOk()
        ->assertSee('Surat Edaran Ramadhan');

    $download = $this->get(route('public.documents.download', $document))->assertOk();
    $cacheControl = (string) $download->headers->get('Cache-Control');
    expect($cacheControl)->toContain('max-age=86400')
        ->and($cacheControl)->toContain('public')
        ->and($cacheControl)->toContain('immutable');
    $download->assertHeader('X-Content-Type-Options', 'nosniff');
    expect(Cache::get("dl:doc:{$document->id}"))->toBe(1);
});

it('streams published post view counts as an SSE event snapshot', function () {
    $author = User::query()->where('email', 'superadmin@example.com')->firstOrFail();
    $ortom = Ortom::query()->where('code', 'PCM')->firstOrFail();
    $post = Post::query()->create([
        'user_id' => $author->id,
        'ortom_id' => $ortom->id,
        'title' => 'Berita streaming',
        'slug' => 'berita-streaming',
        'status' => 'published',
        'published_at' => now()->subMinute(),
    ]);

    $response = $this->get(route('posts.views.stream', $post->id));

    $response->assertOk()
        ->assertHeader('Content-Type', 'text/event-stream; charset=UTF-8')
        ->assertHeader('Cache-Control', 'no-cache, private')
        ->assertHeader('X-Accel-Buffering', 'no');

    // Isi stream diuji lewat uji dua klien (SSE) karena StreamedResponse tidak dijalankan oleh TestResponse.
    expect($post->fresh()->status)->toBe('published');
});

it('rejects the view stream for unpublished posts', function () {
    $author = User::query()->where('email', 'superadmin@example.com')->firstOrFail();
    $ortom = Ortom::query()->where('code', 'PCM')->firstOrFail();
    $post = Post::query()->create([
        'user_id' => $author->id,
        'ortom_id' => $ortom->id,
        'title' => 'Draf streaming',
        'slug' => 'draf-streaming',
    ]);

    $this->get(route('posts.views.stream', $post->id))->assertNotFound();
});
