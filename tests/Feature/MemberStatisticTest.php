<?php

use App\Models\MemberStatistic;
use App\Models\Ortom;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Cache;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

it('allows admin ortom to submit semester report and prevents duplicate period', function () {
    $adminOrtom = User::factory()->create([
        'role_id' => Role::query()->where('name', 'admin-ortom')->value('id'),
        'ortom_id' => Ortom::query()->where('code', 'PM')->value('id'),
        'is_active' => true,
    ]);
    $pm = Ortom::query()->where('code', 'PM')->firstOrFail();

    $this->actingAs($adminOrtom)
        ->post(route('manage.statistics.store'), [
            'ortom_id' => $pm->id,
            'period_year' => 2026,
            'period_semester' => 1,
            'warga_male' => 10,
            'warga_female' => 12,
            'kader_male' => 3,
            'kader_female' => 4,
            'action' => 'submit',
        ])
        ->assertRedirect(route('manage.statistics.index'));

    $this->assertDatabaseHas('member_statistics', [
        'ortom_id' => $pm->id,
        'period_year' => 2026,
        'period_semester' => 1,
        'status' => 'submitted',
        'warga_male' => 10,
    ]);

    $this->actingAs($adminOrtom)
        ->post(route('manage.statistics.store'), [
            'ortom_id' => $pm->id,
            'period_year' => 2026,
            'period_semester' => 1,
            'warga_male' => 1,
            'warga_female' => 1,
            'kader_male' => 1,
            'kader_female' => 1,
            'action' => 'draft',
        ])
        ->assertSessionHasErrors('period_semester');
});

it('verifies report and exposes only verified aggregates publicly', function () {
    $editor = User::query()->where('email', 'editor@example.com')->firstOrFail();
    $submitter = User::factory()->create([
        'role_id' => Role::query()->where('name', 'admin-ortom')->value('id'),
        'ortom_id' => Ortom::query()->where('code', 'PCM')->value('id'),
        'is_active' => true,
    ]);
    $pcm = Ortom::query()->where('code', 'PCM')->firstOrFail();

    $draft = MemberStatistic::query()->create([
        'ortom_id' => $pcm->id,
        'period_year' => 2026,
        'period_semester' => 1,
        'warga_male' => 100,
        'warga_female' => 120,
        'kader_male' => 30,
        'kader_female' => 40,
        'status' => 'submitted',
        'submitted_by' => $submitter->id,
    ]);

    // not verified yet -> public should not count
    $this->get(route('public.statistics'))->assertOk()->assertSee('0');
    expect(Cache::has('portal:statistics:summary'))->toBeTrue();

    $this->actingAs($editor)
        ->post(route('manage.statistics.verify', $draft))
        ->assertRedirect();

    expect(Cache::has('portal:statistics:summary'))->toBeFalse();
    $draft->refresh();
    expect($draft->status)->toBe('verified');
    expect($draft->verified_by)->toBe($editor->id);

    $response = $this->get(route('public.statistics'))->assertOk();
    $response->assertSee('220'); // warga total
    $response->assertSee('70');  // kader total
    $response->assertDontSee('certificate_number');
});
