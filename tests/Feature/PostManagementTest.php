<?php

use App\Jobs\FlushDocumentDownloadCounters;
use App\Jobs\FlushPostViewCounters;
use App\Jobs\GarbageCollectOrphanMedia;
use App\Models\Category;
use App\Models\MediaFile;
use App\Models\Ortom;
use App\Models\Permission;
use App\Models\Post;
use App\Models\PostMedia;
use App\Models\PostWorkflowLog;
use App\Models\Role;
use App\Models\Tag;
use App\Models\User;
use App\Services\ImageService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

it('isolates post queries by Ortom for contributors but not super admins', function () {
    $pm = Ortom::query()->where('code', 'PM')->firstOrFail();
    $ipm = Ortom::query()->where('code', 'IPM')->firstOrFail();
    $author = User::query()->where('email', 'kontributor.pm@example.com')->firstOrFail();
    $pmPost = Post::query()->create(['user_id' => $author->id, 'ortom_id' => $pm->id, 'title' => 'PM post', 'slug' => 'pm-post']);
    Post::query()->withoutGlobalScope('ortom')->create(['user_id' => $author->id, 'ortom_id' => $ipm->id, 'title' => 'IPM post', 'slug' => 'ipm-post']);

    $this->actingAs($author);
    expect(Post::query()->pluck('id')->all())->toBe([$pmPost->id]);

    $admin = User::query()->where('email', 'superadmin@example.com')->firstOrFail();
    $this->actingAs($admin);
    expect(Post::query()->count())->toBe(2);
});

it('denies contributors cross-Ortom post update and delete', function () {
    $author = User::query()->where('email', 'kontributor.pm@example.com')->firstOrFail();
    $ipm = Ortom::query()->where('code', 'IPM')->firstOrFail();
    $target = Post::query()->withoutGlobalScope('ortom')->create([
        'user_id' => $author->id, 'ortom_id' => $ipm->id, 'title' => 'IPM post', 'slug' => 'ipm-private',
    ]);

    $this->actingAs($author)->putJson(route('manage.posts.update', $target->id), [
        'title' => 'modified', 'slug' => 'modified-post', 'intent' => 'draft',
    ])->assertForbidden();
    $this->actingAs($author)->postJson(route('manage.posts.destroy', $target->id))->assertForbidden();
});

it('allows admins to edit posts within their Ortom only', function () {
    $pm = Ortom::query()->where('code', 'PM')->firstOrFail();
    $ipm = Ortom::query()->where('code', 'IPM')->firstOrFail();
    $adminRole = Role::query()->where('name', 'admin-ortom')->firstOrFail();
    $admin = User::factory()->create(['ortom_id' => $pm->id, 'role_id' => $adminRole->id, 'is_active' => true]);
    $author = User::query()->where('email', 'kontributor.pm@example.com')->firstOrFail();
    $own = Post::query()->create(['user_id' => $author->id, 'ortom_id' => $pm->id, 'title' => 'Own', 'slug' => 'own-post']);
    $foreign = Post::query()->withoutGlobalScope('ortom')->create(['user_id' => $author->id, 'ortom_id' => $ipm->id, 'title' => 'Foreign', 'slug' => 'foreign-post']);
    $payload = ['title' => 'Changed', 'slug' => 'changed-own', 'intent' => 'draft'];

    $this->actingAs($admin)->putJson(route('manage.posts.update', $own->id), $payload)->assertOk();
    $this->actingAs($admin)->putJson(route('manage.posts.update', $foreign->id), $payload)->assertForbidden();
});

it('shows CRUD actions and trash management in the post workspace', function () {
    $admin = User::query()->where('email', 'superadmin@example.com')->firstOrFail();
    $pm = Ortom::query()->where('code', 'PM')->firstOrFail();
    $post = Post::query()->create([
        'user_id' => $admin->id,
        'ortom_id' => $pm->id,
        'title' => 'Berita CRUD Lengkap',
        'slug' => 'berita-crud-lengkap',
        'status' => 'published',
        'published_at' => now()->subMinute(),
    ]);

    $this->actingAs($admin)
        ->get(route('manage.posts.index'))
        ->assertOk()
        ->assertSee('Berita CRUD Lengkap')
        ->assertSee('Lihat')
        ->assertSee('Hapus')
        ->assertSee('Tempat sampah');

    $this->actingAs($admin)
        ->post(route('manage.posts.destroy', $post->id))
        ->assertRedirect();

    expect($post->fresh()->trashed())->toBeTrue();

    $this->actingAs($admin)
        ->get(route('manage.posts.index'))
        ->assertOk()
        ->assertSee('Berita CRUD Lengkap')
        ->assertSee('Pulihkan')
        ->assertSee('Hapus permanen');
});

it('counts a published view once per IP within 15 minutes and flushes counts', function () {
    $post = Post::query()->create([
        'user_id' => User::query()->where('email', 'superadmin@example.com')->value('id'),
        'ortom_id' => Ortom::query()->where('code', 'PM')->value('id'),
        'title' => 'Published', 'slug' => 'published-view-test', 'status' => 'published', 'published_at' => now()->subMinute(),
    ]);

    $this->postJson(route('posts.views', $post->id))->assertOk()->assertJson(['counted' => true]);
    $this->postJson(route('posts.views', $post->id))->assertOk()->assertJson(['counted' => false]);
    expect(DB::table('post_view_counters')->where('post_id', $post->id)->value('views_count'))->toBe(1);

    (new FlushPostViewCounters)->handle();
    expect($post->fresh()->views_count)->toBe(1);
});

it('flushes buffered document download counters', function () {
    $documentId = DB::table('documents')->insertGetId([
        'user_id' => User::query()->where('email', 'superadmin@example.com')->value('id'),
        'title' => 'PDF', 'category' => 'khutbah', 'file_path' => 'docs/test.pdf',
        'download_count' => 0, 'is_published' => true, 'created_at' => now(), 'updated_at' => now(),
    ]);
    Cache::put("dl:doc:{$documentId}", 3);

    (new FlushDocumentDownloadCounters)->handle();
    expect(DB::table('documents')->where('id', $documentId)->value('download_count'))->toBe(3)
        ->and(Cache::has("dl:doc:{$documentId}"))->toBeFalse();
});

it('rejects unsafe media paths and garbage collects stale orphan files', function () {
    expect(fn () => MediaFile::normalizePath('../outside.txt'))->toThrow(InvalidArgumentException::class)
        ->and(fn () => MediaFile::normalizePath('/etc/passwd'))->toThrow(InvalidArgumentException::class)
        ->and(MediaFile::normalizePath('posts/cover.webp'))->toBe('posts/cover.webp');

    Storage::fake('public');
    Storage::disk('public')->put('orphan/old.webp', 'old');
    Storage::disk('public')->put('used/current.webp', 'used');
    $userId = User::query()->where('email', 'superadmin@example.com')->value('id');
    DB::table('media_files')->insert([
        ['user_id' => $userId, 'file_path' => 'orphan/old.webp', 'mime_type' => 'image/webp', 'size_bytes' => 3, 'is_committed' => false, 'created_at' => now()->subDays(2), 'updated_at' => now()->subDays(2)],
        ['user_id' => $userId, 'file_path' => 'used/current.webp', 'mime_type' => 'image/webp', 'size_bytes' => 4, 'is_committed' => true, 'created_at' => now()->subDays(2), 'updated_at' => now()->subDays(2)],
    ]);

    (new GarbageCollectOrphanMedia)->handle();
    Storage::disk('public')->assertMissing('orphan/old.webp');
    Storage::disk('public')->assertExists('used/current.webp');
});

it('serves only published posts to the public route', function () {
    $author = User::query()->where('email', 'superadmin@example.com')->firstOrFail();
    $ortomId = Ortom::query()->where('code', 'PM')->value('id');
    $published = Post::query()->create([
        'user_id' => $author->id, 'ortom_id' => $ortomId, 'title' => 'Public', 'slug' => 'public-test',
        'status' => 'published', 'published_at' => now()->subMinute(), 'excerpt' => 'Public excerpt',
    ]);
    Post::query()->create(['user_id' => $author->id, 'ortom_id' => $ortomId, 'title' => 'Draft', 'slug' => 'draft-test']);

    $this->get(route('posts.show', $published->slug))->assertOk()->assertSee('Public');
    $this->get(route('posts.show', 'draft-test'))->assertNotFound();
});

it('creates new tags from comma-separated text while attaching existing tags', function () {
    $admin = User::query()->where('email', 'superadmin@example.com')->firstOrFail();
    $pm = Ortom::query()->where('code', 'PM')->firstOrFail();
    $category = Category::query()->firstOrFail();
    $existing = Tag::query()->firstOrFail();

    $response = $this->actingAs($admin)->postJson(route('manage.posts.store'), [
        'ortom_id' => $pm->id,
        'title' => 'Berita dengan tag baru',
        'slug' => 'berita-dengan-tag-baru',
        'category_id' => $category->id,
        'tag_ids' => [$existing->id],
        'new_tags' => 'Dakwah, Kader, dakwah',
        'intent' => 'draft',
    ]);

    $response->assertCreated();

    $post = Post::query()->withoutGlobalScope('ortom')->where('slug', 'berita-dengan-tag-baru')->firstOrFail();
    expect(Tag::query()->whereRaw('LOWER(name) = ?', ['dakwah'])->count())->toBe(1);
    expect($post->tags()->whereIn('tags.id', [$existing->id])->count())->toBe(1);
    expect($post->tags()->whereRaw('LOWER(tags.name) = ?', ['dakwah'])->exists())->toBeTrue();
    expect($post->tags()->whereRaw('LOWER(tags.name) = ?', ['kader'])->exists())->toBeTrue();
});

it('allows super admins and editor MPI to create posts by choosing an Ortom', function () {
    $pm = Ortom::query()->where('code', 'PM')->firstOrFail();
    $category = Category::query()->firstOrFail();

    foreach (['superadmin@example.com', 'editor@example.com'] as $email) {
        $admin = User::query()->where('email', $email)->firstOrFail();

        $this->actingAs($admin)
            ->get(route('manage.posts.create'))
            ->assertOk()
            ->assertSee('Pilih Ortom');

        $slug = 'lintas-ortom-'.str($email)->before('@')->toString();
        $this->actingAs($admin)->postJson(route('manage.posts.store'), [
            'ortom_id' => $pm->id,
            'title' => 'Berita lintas Ortom '.$email,
            'slug' => $slug,
            'category_id' => $category->id,
            'intent' => 'draft',
        ])->assertCreated()->assertJson(['slug' => $slug]);

        expect(Post::query()->withoutGlobalScope('ortom')->where('slug', $slug)->value('ortom_id'))->toBe($pm->id);
    }
});

it('renders the user and role management views for permitted administrators', function () {
    $admin = User::query()->where('email', 'superadmin@example.com')->firstOrFail();
    $this->actingAs($admin)->get(route('manage.users'))->assertOk()->assertSee('Tambah pengguna');
    $this->actingAs($admin)->get(route('manage.roles'))->assertOk()->assertSee('Peran');

    $contributor = User::query()->where('email', 'kontributor.pm@example.com')->firstOrFail();
    $this->actingAs($contributor)->get(route('manage.roles'))->assertForbidden();
});

it('allows permitted admins to change a user password and validates confirmation', function () {
    $admin = User::query()->where('email', 'superadmin@example.com')->firstOrFail();
    $target = User::query()->where('email', 'kontributor.pm@example.com')->firstOrFail();

    $this->actingAs($admin)->patchJson(route('manage.users.update', $target), [
        'password' => 'password-baru-123',
        'password_confirmation' => 'password-beda-123',
    ])->assertUnprocessable()->assertJsonValidationErrors(['password']);

    $this->actingAs($admin)->patchJson(route('manage.users.update', $target), [
        'password' => 'password-baru-123',
        'password_confirmation' => 'password-baru-123',
    ])->assertOk();

    expect(Hash::check('password-baru-123', $target->refresh()->password))->toBeTrue();
});

it('updates role permissions and invalidates its cached grants', function () {
    $admin = User::query()->where('email', 'superadmin@example.com')->firstOrFail();
    $role = Role::query()->where('name', 'kontributor')->firstOrFail();
    $permission = Permission::query()->where('name', 'berita.terbitkan')->firstOrFail();
    Cache::put("rbac:role:{$role->id}:perms", []);

    $this->actingAs($admin)->putJson(route('manage.roles.update', $role), ['permissions' => [$permission->id]])
        ->assertRedirect();

    expect($role->fresh()->hasPermission('berita.terbitkan'))->toBeTrue();
});

it('creates an admin-managed user only in that admin Ortom', function () {
    $pm = Ortom::query()->where('code', 'PM')->firstOrFail();
    $ipm = Ortom::query()->where('code', 'IPM')->firstOrFail();
    $adminRole = Role::query()->where('name', 'admin-ortom')->firstOrFail();
    $admin = User::factory()->create(['ortom_id' => $pm->id, 'role_id' => $adminRole->id, 'is_active' => true]);

    $this->actingAs($admin)->postJson(route('manage.users.store'), [
        'name' => 'Unit User', 'email' => 'unit-user@example.com', 'ortom_id' => $ipm->id,
        'role_id' => Role::query()->where('name', 'super-admin')->value('id'), 'password' => 'long-password-123',
    ])->assertForbidden();
});

it('registers scheduler jobs through Laravel console route', function () {
    $this->artisan('schedule:list')
        ->expectsOutputToContain('purge-soft-deleted-posts')
        ->expectsOutputToContain('publish-scheduled-posts')
        ->expectsOutputToContain('flush-view-counters')
        ->expectsOutputToContain('flush-download-counters')
        ->expectsOutputToContain('gc-orphan-media')
        ->expectsOutputToContain('prune-expired-reset-tokens')
        ->expectsOutputToContain('warm-public-caches');
});

it('converts a real image to WebP with the configured maximum width', function () {
    if (! extension_loaded('gd') || ! function_exists('imagewebp')) {
        $this->markTestSkipped('Ekstensi GD tidak aktif.');
    }

    Storage::fake('public');

    $source = tempnam(sys_get_temp_dir(), 'portalmu-gd-').'.png';
    $image = imagecreatetruecolor(1600, 800);
    $green = imagecolorallocate($image, 0, 107, 63);
    imagefill($image, 0, 0, $green);
    imagepng($image, $source);
    imagedestroy($image);

    $uploaded = new UploadedFile($source, 'source.png', 'image/png', null, true);
    $path = app(ImageService::class)->uploadAndProcess($uploaded, 'posts', 1200, 80);

    expect($path)->toEndWith('.webp')
        ->and(Storage::disk('public')->exists($path))->toBeTrue();

    $webp = imagecreatefromstring(Storage::disk('public')->get($path));
    expect(imagesx($webp))->toBe(1200)
        ->and(imagesy($webp))->toBe(600);
    imagedestroy($webp);
    @unlink($source);
});

it('stores a processed thumbnail in the public disk and records it as committed media', function () {
    Storage::fake('public');
    $author = User::query()->where('email', 'kontributor.pm@example.com')->firstOrFail();
    $category = Category::query()->firstOrFail();

    Storage::disk('public')->put('posts/processed.webp', 'webp-content');

    $imageService = Mockery::mock(ImageService::class);
    $imageService->shouldReceive('uploadAndProcess')->once()->andReturn('posts/processed.webp');
    $this->app->instance(ImageService::class, $imageService);

    $this->actingAs($author)->postJson(route('manage.posts.store'), [
        'title' => 'Berita dengan thumbnail terproses',
        'slug' => 'berita-thumbnail-terproses',
        'category_id' => $category->id,
        'intent' => 'draft',
        'thumbnail' => UploadedFile::fake()->create('thumbnail.jpg', 1, 'image/jpeg'),
    ])->assertCreated();

    $post = Post::query()->where('slug', 'berita-thumbnail-terproses')->firstOrFail();
    expect($post->thumbnail_path)->toBe('posts/processed.webp')
        ->and(MediaFile::query()->where('post_id', $post->id)->where('is_committed', true)->exists())->toBeTrue();
});

it('stores a multi-photo gallery and commits each processed file', function () {
    Storage::fake('public');
    $author = User::query()->where('email', 'superadmin@example.com')->firstOrFail();
    $category = Category::query()->firstOrFail();
    $pm = Ortom::query()->where('code', 'PM')->firstOrFail();

    Storage::disk('public')->put('posts/gallery/one.webp', 'one');
    Storage::disk('public')->put('posts/gallery/two.webp', 'two');

    $imageService = Mockery::mock(ImageService::class);
    $imageService->shouldReceive('uploadAndProcess')->twice()->andReturn('posts/gallery/one.webp', 'posts/gallery/two.webp');
    $this->app->instance(ImageService::class, $imageService);

    $this->actingAs($author)->postJson(route('manage.posts.store'), [
        'ortom_id' => $pm->id,
        'title' => 'Berita dengan galeri',
        'slug' => 'berita-dengan-galeri',
        'category_id' => $category->id,
        'intent' => 'draft',
        'gallery_images' => [
            UploadedFile::fake()->create('one.jpg', 1, 'image/jpeg'),
            UploadedFile::fake()->create('two.jpg', 1, 'image/jpeg'),
        ],
        'gallery_captions' => ['Foto pertama', 'Foto kedua'],
    ])->assertCreated();

    $post = Post::query()->withoutGlobalScope('ortom')->where('slug', 'berita-dengan-galeri')->firstOrFail();
    expect($post->gallery()->count())->toBe(2)
        ->and(MediaFile::query()->where('post_id', $post->id)->where('is_committed', true)->count())->toBe(2);
});

it('deletes selected gallery photos and their media records', function () {
    Storage::fake('public');
    $admin = User::query()->where('email', 'superadmin@example.com')->firstOrFail();
    $pm = Ortom::query()->where('code', 'PM')->firstOrFail();
    $category = Category::query()->firstOrFail();

    $post = Post::query()->create([
        'user_id' => $admin->id,
        'ortom_id' => $pm->id,
        'category_id' => $category->id,
        'title' => 'Berita hapus galeri',
        'slug' => 'berita-hapus-galeri',
        'status' => 'draft',
    ]);
    Storage::disk('public')->put('posts/gallery/delete.webp', 'delete');
    $gallery = $post->gallery()->create([
        'file_path' => 'posts/gallery/delete.webp',
        'caption' => 'Dihapus',
        'file_size' => 6,
        'sort_order' => 0,
    ]);
    MediaFile::query()->create([
        'post_id' => $post->id,
        'user_id' => $admin->id,
        'file_path' => 'posts/gallery/delete.webp',
        'mime_type' => 'image/webp',
        'size_bytes' => 6,
        'is_committed' => true,
    ]);

    $this->actingAs($admin)->putJson(route('manage.posts.update', $post->id), [
        'title' => 'Berita hapus galeri diperbarui',
        'slug' => 'berita-hapus-galeri',
        'category_id' => $category->id,
        'intent' => 'draft',
        'delete_gallery_ids' => [$gallery->id],
    ])->assertOk();

    Storage::disk('public')->assertMissing('posts/gallery/delete.webp');
    expect(PostMedia::query()->whereKey($gallery->id)->exists())->toBeFalse()
        ->and(MediaFile::query()->where('file_path', 'posts/gallery/delete.webp')->exists())->toBeFalse();
});

it('rejects thumbnail upload with a clear validation error when GD is unavailable', function () {
    $author = User::query()->where('email', 'kontributor.pm@example.com')->firstOrFail();
    $category = Category::query()->firstOrFail();

    if (extension_loaded('gd')) {
        $this->markTestSkipped('GD tersedia, test fallback dijalankan saat GD tidak tersedia.');
    }

    $this->actingAs($author)->postJson(route('manage.posts.store'), [
        'title' => 'Berita thumbnail tanpa GD',
        'slug' => 'berita-thumbnail-tanpa-gd',
        'category_id' => $category->id,
        'intent' => 'draft',
        'thumbnail' => UploadedFile::fake()->create('thumbnail.jpg', 1, 'image/jpeg'),
    ])->assertUnprocessable()->assertJsonValidationErrors(['thumbnail']);
});

it('renders create and edit views and safely preserves rich text content', function () {
    $author = User::query()->where('email', 'kontributor.pm@example.com')->firstOrFail();
    $category = Category::query()->firstOrFail();
    $tag = Tag::query()->firstOrFail();

    $this->actingAs($author)
        ->get(route('manage.posts.create'))
        ->assertOk()
        ->assertSee('Tulis berita')
        ->assertSee('quill.getSemanticHTML()', false)
        ->assertSee('name="content"', false);

    $this->actingAs($author)->postJson(route('manage.posts.store'), [
        'title' => 'Naskah Tiptap',
        'slug' => 'naskah-tiptap',
        'excerpt' => 'Ringkasan',
        'category_id' => $category->id,
        'tag_ids' => [$tag->id],
        'content' => '<p>Isi <strong>berita</strong></p><script>alert(1)</script><p><a href="javascript:alert(1)" onclick="alert(1)">tautan</a></p>',
        'intent' => 'submit',
    ])->assertCreated();

    $post = Post::query()->where('slug', 'naskah-tiptap')->firstOrFail();
    expect($post->status)->toBe('pending')
        ->and($post->content)->toContain('<strong>berita</strong>')
        ->and($post->content)->toContain('<a>tautan</a>')
        ->and($post->content)->not->toContain('<script', 'javascript:', 'onclick=')
        ->and($post->tags()->whereKey($tag->id)->exists())->toBeTrue();

    expect(PostWorkflowLog::query()
        ->where('post_id', $post->id)
        ->where('from_status', 'draft')
        ->where('to_status', 'pending')
        ->exists())->toBeTrue();

    $editor = User::query()->where('email', 'editor@example.com')->firstOrFail();
    $this->actingAs($editor)->putJson(route('manage.posts.review', $post->id), [
        'decision' => 'revision',
        'note' => 'Perbaiki isi',
    ])->assertOk();

    $this->actingAs($author)
        ->get(route('manage.posts.edit', $post->id))
        ->assertOk()
        ->assertSee('name="content"', false);

    $this->actingAs($author)->putJson(route('manage.posts.update', $post->id), [
        'title' => 'Naskah Quill diperbarui',
        'slug' => 'naskah-tiptap',
        'content' => '<h2>Subjudul <em>format</em></h2><script>alert(2)</script>',
        'intent' => 'draft',
    ])->assertOk();

    expect($post->refresh()->content)->toContain('<h2>Subjudul <em>format</em></h2>')
        ->not->toContain('<script');
});

it('stores moderation notes in the workflow log', function () {
    $editor = User::query()->where('email', 'editor@example.com')->firstOrFail();
    $author = User::query()->where('email', 'kontributor.pm@example.com')->firstOrFail();
    $ortomId = $author->ortom_id;
    $post = Post::query()->create([
        'user_id' => $author->id,
        'ortom_id' => $ortomId,
        'title' => 'Perlu Revisi',
        'slug' => 'perlu-revisi',
        'status' => 'pending',
    ]);

    $this->actingAs($editor)->putJson(route('manage.posts.review', $post->id), [
        'decision' => 'revision',
        'note' => 'Tambahkan sumber kegiatan',
    ])->assertOk();

    $post->refresh();
    expect($post->status)->toBe('revision')
        ->and($post->rejection_reason)->toBe('Tambahkan sumber kegiatan');

    expect(PostWorkflowLog::query()
        ->where('post_id', $post->id)
        ->where('from_status', 'pending')
        ->where('to_status', 'revision')
        ->where('note', 'Tambahkan sumber kegiatan')
        ->exists())->toBeTrue();
});

it('renders the role-aware management dashboard', function () {
    $superAdmin = User::query()->where('email', 'superadmin@example.com')->firstOrFail();

    $this->actingAs($superAdmin)
        ->get(route('manage.dashboard'))
        ->assertOk()
        ->assertSee('Selamat datang')
        ->assertSee('Cakupan sistem')
        ->assertSee('Peran');

    $contributor = User::query()->where('email', 'kontributor.pm@example.com')->firstOrFail();
    $this->actingAs($contributor)
        ->get(route('manage.dashboard'))
        ->assertOk()
        ->assertSee($contributor->ortom->name)
        ->assertSee('Cakupan');
});

it('rejects uploads that exceed the server upload limit with a clear message', function () {
    $author = User::query()->where('email', 'kontributor.pm@example.com')->firstOrFail();
    $category = Category::query()->firstOrFail();
    $tmp = tempnam(sys_get_temp_dir(), 'upl');
    file_put_contents($tmp, 'x');
    $file = new UploadedFile($tmp, 'besar.jpg', 'image/jpeg', UPLOAD_ERR_INI_SIZE, true);

    $this->actingAs($author)->postJson(route('manage.posts.store'), [
        'title' => 'Berita terlalu besar',
        'slug' => 'berita-terlalu-besar',
        'category_id' => $category->id,
        'intent' => 'draft',
        'thumbnail' => $file,
    ])->assertUnprocessable()->assertJsonValidationErrors(['thumbnail']);
});

it('renders a friendly 413 page when the POST body exceeds post_max_size', function () {
    $request = Request::create('/manage/posts', 'POST');
    $response = app(ExceptionHandler::class)
        ->render($request, new PostTooLargeException);

    expect($response->getStatusCode())->toBe(413)
        ->and($response->getContent())->toContain('terlalu besar');
});
