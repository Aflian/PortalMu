<?php

use App\Models\Asset;
use App\Models\CadreMember;
use App\Models\Ortom;
use App\Models\Post;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

it('adds baseline security headers to public responses', function () {
    $response = $this->get('/')->assertOk();

    $response->assertHeader('X-Content-Type-Options', 'nosniff');
    $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=(self)');
});

it('does not expose sensitive cadre or asset fields on public pages', function () {
    $admin = User::query()->where('email', 'superadmin@example.com')->firstOrFail();
    $ortom = Ortom::query()->where('code', 'PCM')->firstOrFail();

    CadreMember::query()->create([
        'ortom_id' => $ortom->id,
        'full_name' => 'Nama Kader Rahasia Fase Enam',
        'gender' => 'L',
        'nbm' => 'NBM-SENSITIF-606',
        'created_by' => $admin->id,
    ]);

    Asset::query()->create([
        'ortom_id' => $ortom->id,
        'asset_type' => 'tanah',
        'name' => 'Aset Rahasia Fase Enam',
        'area_m2' => 144,
        'wakaf_status' => 'bersertifikat',
        'certificate_number' => 'SERT-SENSITIF-606',
        'estimated_value' => 606606606,
        'is_verified' => true,
        'verified_by' => $admin->id,
        'verified_at' => now(),
        'created_by' => $admin->id,
    ]);

    foreach (['/', '/data-kampar', '/aset-wakaf', '/peta-aum'] as $url) {
        $this->get($url)
            ->assertOk()
            ->assertDontSee('Nama Kader Rahasia Fase Enam')
            ->assertDontSee('NBM-SENSITIF-606')
            ->assertDontSee('SERT-SENSITIF-606')
            ->assertDontSee('606606606');
    }
});

it('covers the four release personas across public and manage routes', function () {
    $kontributor = User::query()->where('email', 'kontributor.pm@example.com')->firstOrFail();
    $editor = User::query()->where('email', 'editor@example.com')->firstOrFail();
    $admin = User::query()->where('email', 'superadmin@example.com')->firstOrFail();

    $this->get('/')->assertOk();
    $this->get('/data-kampar')->assertOk();

    $this->actingAs($kontributor)->get('/manage/posts')->assertOk();
    $this->actingAs($editor)->get('/manage/posts/create')->assertOk();
    $this->actingAs($admin)->get('/manage/users')->assertOk();

    $this->actingAs($kontributor)->get('/manage/users')->assertForbidden();
    $this->actingAs($kontributor)->get('/manage/roles')->assertForbidden();
});

it('blocks cross-Ortom post and cadre management routes', function () {
    $pm = Ortom::query()->where('code', 'PM')->firstOrFail();
    $ipm = Ortom::query()->where('code', 'IPM')->firstOrFail();
    $adminRole = Role::query()->where('name', 'admin-ortom')->firstOrFail();
    $admin = User::factory()->create([
        'ortom_id' => $pm->id,
        'role_id' => $adminRole->id,
        'is_active' => true,
    ]);

    $foreign = Post::query()->withoutGlobalScope('ortom')->create([
        'user_id' => $admin->id,
        'ortom_id' => $ipm->id,
        'title' => 'Naskah lintas Ortom Fase Enam',
        'slug' => 'naskah-lintas-ortom-fase-enam',
    ]);

    $this->actingAs($admin)->get(route('manage.posts.edit', $foreign->id))->assertForbidden();
    $this->actingAs($admin)->putJson(route('manage.posts.update', $foreign->id), [
        'title' => 'Diubah lintas Ortom',
        'slug' => 'diubah-lintas-ortom',
        'intent' => 'draft',
    ])->assertForbidden();
});
