<?php

use App\Models\Asset;
use App\Models\CadreMember;
use App\Models\MemberStatistic;
use App\Models\Ortom;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Cache;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

it('keeps cadre member data internal and scoped to ortom', function () {
    $pcm = Ortom::query()->where('code', 'PCM')->value('id');
    $pm = Ortom::query()->where('code', 'PM')->value('id');

    $adminPcm = User::factory()->create([
        'role_id' => Role::query()->where('name', 'admin-ortom')->value('id'),
        'ortom_id' => $pcm,
        'is_active' => true,
    ]);
    $adminPm = User::factory()->create([
        'role_id' => Role::query()->where('name', 'admin-ortom')->value('id'),
        'ortom_id' => $pm,
        'is_active' => true,
    ]);

    $cadre = CadreMember::query()->create([
        'ortom_id' => $pcm,
        'full_name' => 'Kader PCM',
        'gender' => 'L',
        'nbm' => 'NBM-RAHASIA-1',
        'created_by' => $adminPcm->id,
    ]);

    $this->actingAs($adminPcm)->get(route('manage.cadres.index'))->assertOk()->assertSee('Kader PCM');
    $this->actingAs($adminPm)->get(route('manage.cadres.index'))->assertOk()->assertDontSee('Kader PCM');
    $this->actingAs($adminPm)->get(route('manage.cadres.edit', $cadre))->assertForbidden();

    $this->get(route('public.statistics'))->assertOk()->assertDontSee('Kader PCM')->assertDontSee('NBM-RAHASIA-1');
    $this->get(route('public.assets'))->assertOk()->assertDontSee('Kader PCM')->assertDontSee('NBM-RAHASIA-1');
});

it('keeps public home statistics and asset summaries synchronized with verified database aggregates', function () {
    $admin = User::query()->where('email', 'superadmin@example.com')->firstOrFail();
    $ortom = Ortom::query()->where('code', 'PCM')->firstOrFail();

    Cache::forget('portal:kampar:summary');
    Cache::forget('portal:home:assets:summary');

    MemberStatistic::query()->create([
        'ortom_id' => $ortom->id,
        'period_year' => 2026,
        'period_semester' => 2,
        'warga_male' => 120,
        'warga_female' => 80,
        'kader_male' => 55,
        'kader_female' => 45,
        'status' => 'verified',
        'verified_by' => $admin->id,
        'verified_at' => now(),
        'submitted_by' => $admin->id,
    ]);

    Asset::query()->create([
        'ortom_id' => $ortom->id,
        'asset_type' => 'tanah',
        'name' => 'Tanah Wakaf Sinkron',
        'area_m2' => 300,
        'wakaf_status' => 'bersertifikat',
        'is_verified' => true,
        'verified_by' => $admin->id,
        'verified_at' => now(),
        'created_by' => $admin->id,
    ]);

    $stats = Cache::remember('portal:kampar:summary', now()->addHour(), fn () => MemberStatistic::query()->verified()->selectRaw('SUM(warga_male) warga_male, SUM(warga_female) warga_female, SUM(kader_male) kader_male, SUM(kader_female) kader_female')->first()->toArray());

    $response = $this->get(route('home'))->assertOk();
    $response->assertSee(number_format(200, 0, ',', '.'));
    $response->assertSee(number_format(100, 0, ',', '.'));
    $response->assertSee(number_format(300, 0, ',', '.'));

    expect((int) $stats['warga_male'])->toBeGreaterThanOrEqual(120);
    expect((int) $stats['warga_female'])->toBeGreaterThanOrEqual(80);
});

it('isolates asset summary caches and rebuilds an outdated cache shape', function () {
    Cache::put('portal:assets:summary', ['total_count' => 0], now()->addHours(24));

    $this->get(route('home'))->assertOk();
    expect(Cache::has('portal:home:assets:summary'))->toBeTrue();

    $this->get(route('public.assets'))->assertOk()->assertSee('Rekap per jenis aset');
    expect(Cache::get('portal:assets:summary'))->toHaveKey('rows');
});

it('shows only verified asset aggregates publicly and hides sensitive fields', function () {
    $admin = User::query()->where('email', 'superadmin@example.com')->firstOrFail();
    $ortom = Ortom::query()->where('code', 'PCM')->firstOrFail();

    Asset::query()->create([
        'ortom_id' => $ortom->id,
        'asset_type' => 'tanah',
        'name' => 'Tanah Wakaf Belum Verifikasi',
        'area_m2' => 100,
        'wakaf_status' => 'proses',
        'certificate_number' => 'SERT-RAHASIA-001',
        'estimated_value' => 999999999,
        'is_verified' => false,
        'created_by' => $admin->id,
    ]);

    $verified = Asset::query()->create([
        'ortom_id' => $ortom->id,
        'asset_type' => 'gedung',
        'name' => 'Gedung Dakwah',
        'area_m2' => 250,
        'wakaf_status' => 'bersertifikat',
        'certificate_number' => 'SERT-RAHASIA-002',
        'estimated_value' => 123456789,
        'is_verified' => true,
        'verified_by' => $admin->id,
        'verified_at' => now(),
        'created_by' => $admin->id,
    ]);

    $response = $this->get(route('public.assets'))->assertOk();
    $response->assertSee('Total aset terverifikasi');
    $response->assertDontSee('Tanah Wakaf Belum Verifikasi');
    $response->assertDontSee('SERT-RAHASIA-001');
    $response->assertDontSee('SERT-RAHASIA-002');
    $response->assertDontSee('999999999');
    $response->assertDontSee('123456789');

    expect(Cache::has('portal:assets:summary'))->toBeTrue();
    $verified->update(['name' => 'Gedung Dakwah Update']);
    expect(Cache::has('portal:assets:summary'))->toBeFalse();
});

it('requires verification permission for asset verification and scopes asset management', function () {
    $pcm = Ortom::query()->where('code', 'PCM')->value('id');
    $pm = Ortom::query()->where('code', 'PM')->value('id');
    $adminPcm = User::factory()->create([
        'role_id' => Role::query()->where('name', 'admin-ortom')->value('id'),
        'ortom_id' => $pcm,
        'is_active' => true,
    ]);
    $adminPm = User::factory()->create([
        'role_id' => Role::query()->where('name', 'admin-ortom')->value('id'),
        'ortom_id' => $pm,
        'is_active' => true,
    ]);
    $super = User::query()->where('email', 'superadmin@example.com')->firstOrFail();

    $asset = Asset::query()->create([
        'ortom_id' => $pcm->id ?? $pcm,
        'asset_type' => 'kendaraan',
        'name' => 'Ambulans PCM',
        'wakaf_status' => 'belum',
        'created_by' => $adminPcm->id,
    ]);

    $this->actingAs($adminPm)->post(route('manage.assets.verify', $asset))->assertForbidden();
    $this->actingAs($adminPm)->get(route('manage.assets.edit', $asset))->assertForbidden();

    $this->actingAs($super)->post(route('manage.assets.verify', $asset))->assertRedirect();
    $asset->refresh();
    expect($asset->is_verified)->toBeTrue();
});
