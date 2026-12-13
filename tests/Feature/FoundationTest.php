<?php

use App\Models\Ortom;
use App\Models\Post;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

it('seeds the roles and hierarchical ortoms idempotently', function () {
    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    expect(Role::query()->count())->toBe(5)
        ->and(Ortom::query()->count())->toBe(10)
        ->and(Ortom::query()->where('code', 'PCM')->firstOrFail()->children()->count())->toBe(9);
});

it('relates users to their ortom and role and scopes users by ortom', function () {
    $this->seed(DatabaseSeeder::class);

    $user = User::query()->where('email', 'kontributor.pm@example.com')->firstOrFail();
    $pm = Ortom::query()->where('code', 'PM')->firstOrFail();

    expect($user->ortom->is($pm))->toBeTrue()
        ->and($user->role->name)->toBe('kontributor')
        ->and(User::query()->forOrtom($pm->id)->count())->toBe(1)
        ->and($user->canLogin())->toBeTrue()
        ->and($user->can_login_with)->toBe('nbm');
});

it('excludes inactive users from login eligibility', function () {
    $user = User::factory()->create(['is_active' => false]);

    expect($user->canLogin())->toBeFalse();
});

it('scopes posts to the authenticated user Ortom and permits admin to view all', function () {
    $this->seed(DatabaseSeeder::class);
    $pm = Ortom::query()->where('code', 'PM')->firstOrFail();
    $ipm = Ortom::query()->where('code', 'IPM')->firstOrFail();
    $author = User::query()->where('email', 'kontributor.pm@example.com')->firstOrFail();

    $pmPost = Post::query()->create(['user_id' => $author->id, 'ortom_id' => $pm->id, 'title' => 'PM', 'slug' => 'post-pm']);
    Post::query()->create(['user_id' => $author->id, 'ortom_id' => $ipm->id, 'title' => 'IPM', 'slug' => 'post-ipm']);

    $this->actingAs($author);
    expect(Post::query()->pluck('id')->all())->toBe([$pmPost->id]);

    $admin = User::query()->where('email', 'superadmin@example.com')->firstOrFail();
    $this->actingAs($admin);
    expect(Post::query()->count())->toBe(2);
});
