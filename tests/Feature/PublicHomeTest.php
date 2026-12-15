<?php

use App\Models\Category;
use App\Models\Ortom;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Cache\DatabaseStore;
use Illuminate\Support\Facades\Cache;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

it('shows only published news and presents an honest empty state', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Belum ada berita yang diterbitkan.')
        ->assertDontSee('12.480')
        ->assertDontSee('1.284');

    expect(Cache::has('portal:home'))->toBeTrue();

    $author = User::query()->where('email', 'superadmin@example.com')->firstOrFail();
    $ortom = Ortom::query()->where('code', 'PM')->firstOrFail();
    $category = Category::query()->firstOrFail();

    Post::query()->create([
        'user_id' => $author->id,
        'ortom_id' => $ortom->id,
        'category_id' => $category->id,
        'title' => 'Naskah belum terbit',
        'slug' => 'naskah-belum-terbit-public-home',
        'status' => 'draft',
    ]);
    expect(Cache::has('portal:home'))->toBeFalse();

    Post::query()->create([
        'user_id' => $author->id,
        'ortom_id' => $ortom->id,
        'category_id' => $category->id,
        'title' => 'Berita terbit yang nyata',
        'slug' => 'berita-terbit-public-home',
        'status' => 'published',
        'published_at' => now()->subMinute(),
        'excerpt' => 'Ringkasan berita terbit.',
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Berita terbit yang nyata')
        ->assertDontSee('Naskah belum terbit')
        ->assertSee(route('posts.show', 'berita-terbit-public-home'));
});

it('paginates older public news with cursor navigation', function () {
    $author = User::query()->where('email', 'superadmin@example.com')->firstOrFail();
    $ortom = Ortom::query()->where('code', 'PM')->firstOrFail();
    $category = Category::query()->firstOrFail();

    foreach (range(1, 15) as $index) {
        Post::query()->create([
            'user_id' => $author->id,
            'ortom_id' => $ortom->id,
            'category_id' => $category->id,
            'title' => "Warta publik {$index}",
            'slug' => "warta-publik-{$index}",
            'status' => 'published',
            'published_at' => now()->subMinutes($index),
        ]);
    }

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Warta publik 1')
        ->assertSee('Next');
});

it('filters published news by keyword and Ortom', function () {
    $author = User::query()->where('email', 'superadmin@example.com')->firstOrFail();
    $ortom = Ortom::query()->where('code', 'PM')->firstOrFail();
    $category = Category::query()->firstOrFail();

    Post::query()->create([
        'user_id' => $author->id,
        'ortom_id' => $ortom->id,
        'category_id' => $category->id,
        'title' => 'Pelatihan jurnalistik kader muda',
        'slug' => 'pelatihan-jurnalistik-public-home',
        'content' => 'Laporan kegiatan jurnalistik persyarikatan.',
        'status' => 'published',
        'published_at' => now()->subMinute(),
    ]);

    $this->get(route('home', ['q' => 'jurnalistik', 'ortom' => $ortom->id, 'category' => $category->id]))
        ->assertOk()
        ->assertSee('Pelatihan jurnalistik kader muda')
        ->assertSee('1 hasil ditampilkan');

    $this->get(route('home', ['q' => 'persyarikatan']))
        ->assertOk()
        ->assertSee('Pelatihan jurnalistik kader muda');

    $this->get(route('home', ['q' => 'tidak-ada-hasil']))
        ->assertOk()
        ->assertSee('Tidak ada berita yang cocok');
});

it('serves article metadata, related news, and a WhatsApp share link', function () {
    $author = User::query()->where('email', 'superadmin@example.com')->firstOrFail();
    $ortom = Ortom::query()->where('code', 'PM')->firstOrFail();
    $category = Category::query()->firstOrFail();
    $tag = Tag::query()->firstOrFail();

    Post::query()->create([
        'user_id' => $author->id,
        'ortom_id' => $ortom->id,
        'category_id' => $category->id,
        'title' => 'Berita terkait untuk artikel',
        'slug' => 'berita-terkait-public-post',
        'status' => 'published',
        'published_at' => now()->subMinutes(2),
    ]);

    $post = Post::query()->create([
        'user_id' => $author->id,
        'ortom_id' => $ortom->id,
        'category_id' => $category->id,
        'title' => 'Artikel detail publik',
        'slug' => 'artikel-detail-public-post',
        'excerpt' => 'Ringkasan artikel dari database',
        'content' => '<p>Isi <strong>artikel aman</strong></p><script>alert("x")</script>',
        'thumbnail_path' => 'posts/thumbnail.webp',
        'status' => 'published',
        'views_count' => 7,
        'published_at' => now()->subMinute(),
    ]);
    $post->tags()->sync([$tag->id]);
    $post->gallery()->create([
        'file_path' => 'posts/gallery.webp',
        'caption' => 'Foto kegiatan dari database',
        'sort_order' => 1,
    ]);

    $this->get(route('posts.show', $post->slug))
        ->assertOk()
        ->assertSee('og:title', false)
        ->assertSee('og:image', false)
        ->assertSee('fetchpriority="high"', false)
        ->assertSee('Foto kegiatan dari database')
        ->assertSee('Artikel detail publik')
        ->assertSee('<p>Isi <strong>artikel aman</strong></p>', false)
        ->assertDontSee('alert("x")')
        ->assertSee('Ringkasan artikel dari database')
        ->assertSee($author->name)
        ->assertSee($ortom->name)
        ->assertSee($category->name)
        ->assertSee(route('channels.show', $ortom->code))
        ->assertSee(route('posts.category', $category->slug))
        ->assertSee('7 pembaca')
        ->assertSee('Berita terkait untuk artikel')
        ->assertSee('Bagikan di WhatsApp')
        ->assertSee(urlencode('Artikel detail publik '.route('posts.show', $post->slug)), false)
        ->assertSee(route('posts.tag', $tag->slug))
        ->assertDontSee('<script>alert')
        ->assertDontSee('PCM Bangkinang Kota Tetapkan Jadwal')
        ->assertDontSee('Lazismu Kampar Salurkan 180 Paket');
});

it('serves channel and category/tag archives across Ortom scopes', function () {
    $author = User::query()->where('email', 'superadmin@example.com')->firstOrFail();
    $ortom = Ortom::query()->where('code', 'PM')->firstOrFail();
    $category = Category::query()->firstOrFail();
    $tag = Tag::query()->firstOrFail();
    $post = Post::query()->create([
        'user_id' => $author->id,
        'ortom_id' => $ortom->id,
        'category_id' => $category->id,
        'title' => 'Berita kanal PM',
        'slug' => 'berita-kanal-public-archive',
        'status' => 'published',
        'published_at' => now()->subMinute(),
    ]);
    $post->tags()->sync([$tag->id]);

    $this->get(route('channels.show', $ortom->code))
        ->assertOk()
        ->assertSee('Berita kanal PM');
    $this->get(route('channels.show', $ortom->code))
        ->assertOk()
        ->assertSee('Berita kanal PM');
    expect(Cache::has("portal:channel:{$ortom->id}:p1"))->toBeTrue();
    $post->update(['title' => 'Berita kanal PM diperbarui']);
    expect(Cache::has("portal:channel:{$ortom->id}:p1"))->toBeFalse();

    $this->get(route('posts.category', $category->slug))
        ->assertOk()
        ->assertSee('Berita kanal PM diperbarui');
    $this->get(route('posts.tag', $tag->slug))
        ->assertOk()
        ->assertSee('Berita kanal PM diperbarui');
});

it('counts public article views for readers outside the author Ortom', function () {
    $author = User::query()->where('email', 'superadmin@example.com')->firstOrFail();
    $ortom = Ortom::query()->where('code', 'IPM')->firstOrFail();
    $post = Post::query()->create([
        'user_id' => $author->id,
        'ortom_id' => $ortom->id,
        'title' => 'Artikel pembaca publik',
        'slug' => 'artikel-view-publik',
        'status' => 'published',
        'published_at' => now()->subMinute(),
    ]);
    $reader = User::query()->where('email', 'kontributor.pm@example.com')->firstOrFail();

    $this->actingAs($reader)->postJson(route('posts.views', $post->id))
        ->assertOk()
        ->assertJson(['counted' => true]);
});

it('reads cached public pages back from a serializing cache store', function () {
    config(['cache.default' => 'database']);
    expect(Cache::store()->getStore())->toBeInstanceOf(DatabaseStore::class);

    $author = User::query()->where('email', 'superadmin@example.com')->firstOrFail();
    $ortom = Ortom::query()->where('code', 'PM')->firstOrFail();
    $category = Category::query()->firstOrFail();
    Post::query()->create([
        'user_id' => $author->id,
        'ortom_id' => $ortom->id,
        'category_id' => $category->id,
        'title' => 'Berita cache database',
        'slug' => 'berita-cache-database-public',
        'status' => 'published',
        'published_at' => now()->subMinute(),
    ]);

    $this->get(route('home'))->assertOk();
    $this->get(route('home'))->assertOk()->assertSee('Berita cache database');

    $this->get(route('channels.show', $ortom->code))->assertOk();
    $this->get(route('channels.show', $ortom->code))->assertOk()->assertSee('Berita cache database');

    $this->get(route('posts.show', 'berita-cache-database-public'))->assertOk();
    $this->get(route('posts.show', 'berita-cache-database-public'))
        ->assertOk()
        ->assertSee('Berita cache database');
});
