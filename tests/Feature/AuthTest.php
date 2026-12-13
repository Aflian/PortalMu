<?php

use App\Models\Ortom;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

it('logs in with a valid email address', function () {
    $this->postJson('/login', [
        'identity' => 'superadmin@example.com',
        'password' => 'password',
    ])->assertOk()->assertJson([
        'message' => 'Login berhasil.',
    ]);
});

it('logs in with a valid NBM', function () {
    $this->postJson('/login', [
        'identity' => 'NBM-000001',
        'password' => 'password',
    ])->assertOk()->assertJson([
        'message' => 'Login berhasil.',
    ]);
});

it('rejects an invalid password', function () {
    $this->postJson('/login', [
        'identity' => 'superadmin@example.com',
        'password' => 'wrong-password',
    ])->assertUnprocessable()->assertJsonValidationErrors('identity');
});

it('blocks inactive users from logging in', function () {
    $pmUser = User::query()->where('email', 'kontributor.pm@example.com')->first();
    $pmUser->update(['is_active' => false]);
    $this->postJson('/login', [
        'identity' => 'kontributor.pm@example.com',
        'password' => 'password',
    ])->assertUnprocessable()->assertJsonValidationErrors('identity');
});

it('enforces a rate limit on login', function () {
    RateLimiter::for('login', fn () => Limit::perMinute(2));
    $this->postJson('/login', ['identity' => 'kontributor@example.com', 'password' => 'password']);
    $this->postJson('/login', ['identity' => 'kontributor@example.com', 'password' => 'password']);
    $this->postJson('/login', ['identity' => 'kontributor@example.com', 'password' => 'password'])->assertStatus(429);
});

it('submits an account application as a pending inactive user', function () {
    $role = Role::query()->where('name', 'kontributor')->first();
    $ortom = Ortom::query()->where('code', 'PM')->first();
    $this->postJson('/register', [
        'name' => 'Test Cadet',
        'nbm' => 'NBM-999999',
        'email' => 'new.cadet@example.com',
        'whatsapp_number' => '6281234567890',
        'ortom_id' => $ortom->id,
        'role_id' => $role->id,
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertCreated()->assertJson([
        'message' => 'Pengajuan akun dikirim. Menunggu persetujuan Admin Ortom.',
    ]);

    $user = User::query()->where('nbm', 'NBM-999999')->first();
    expect($user->application_status)->toBe('pending')
        ->and($user->is_active)->toBeFalse();
});

it('rejects an account application with missing fields', function () {
    $this->postJson('/register', [
        'name' => 'Incomplete',
    ])->assertUnprocessable()->assertJsonValidationErrors(['nbm', 'email', 'ortom_id', 'password']);
});

it('retrieves the authenticated user profile', function () {
    $user = User::query()->where('email', 'superadmin@example.com')->first();
    $this->actingAs($user)->getJson('/me')->assertOk()->assertJson([
        'email' => 'superadmin@example.com',
        'role' => 'super-admin',
    ]);
});

it('requires authentication before logout', function () {
    $this->postJson('/logout')->assertStatus(401);
});

it('grants a permission to the editor role and caches it', function () {
    $role = Role::query()->where('name', 'editor-mpi')->first();
    expect(in_array('berita.terbitkan', $role->cachedPermissions(), true))->toBeTrue();
});

it('denies a permission that is not granted to a contributor role', function () {
    $role = Role::query()->where('name', 'kontributor')->first();
    expect(in_array('berita.terbitkan', $role->cachedPermissions(), true))->toBeFalse();
});

it('denies cross-Ortom isolation for contributor role', function () {
    $pmUser = User::query()->where('email', 'kontributor.pm@example.com')->first();
    $ipmOrtom = Ortom::query()->where('code', 'IPM')->first();
    $this->actingAs($pmUser)
        ->getJson('/manage?ortom_id='.$ipmOrtom->id)
        ->assertForbidden();
});

it('allows same-Ortom access for contributor role', function () {
    $pmUser = User::query()->where('email', 'kontributor.pm@example.com')->first();
    $pmOrtom = Ortom::query()->where('code', 'PM')->first();
    $this->actingAs($pmUser)
        ->getJson('/manage?ortom_id='.$pmOrtom->id)
        ->assertOk();
});

it('allows super admin to bypass isolation', function () {
    $admin = User::query()->where('email', 'superadmin@example.com')->first();
    $ipmOrtom = Ortom::query()->where('code', 'IPM')->first();
    $this->actingAs($admin)->getJson('/manage?ortom_id='.$ipmOrtom->id);
});

it('renders the login page', function () {
    $this->get('/login');
});

it('renders the forgot-password form', function () {
    $this->get('/password/reset')->assertOk();
});

it('does not create a reset token when local mailer logs messages only', function () {
    config(['mail.default' => 'log']);
    $user = User::query()->where('email', 'superadmin@example.com')->first();

    $this->postJson('/password/reset/request', ['identity' => 'superadmin@example.com'])
        ->assertOk()
        ->assertJsonFragment(['message' => 'MAIL_MAILER=log: tautan reset dicatat ke storage/logs/laravel.log di lingkungan lokal.']);

    expect($user->refresh()->password_reset_token)->toBeNull();
});

it('sends a reset message and stores hashed expiring token when mail is enabled', function () {
    Mail::fake();
    config(['mail.default' => 'array']);
    $user = User::query()->where('email', 'superadmin@example.com')->firstOrFail();

    $this->postJson('/password/reset/request', ['identity' => $user->email])->assertOk();

    expect($user->refresh()->password_reset_token)->not->toBeNull()
        ->and($user->password_reset_expires_at->isFuture())->toBeTrue();
});

it('sends a password reset link to the email associated with an NBM', function () {
    Mail::fake();
    $user = User::query()->where('email', 'superadmin@example.com')->firstOrFail();

    $this->postJson('/password/reset/request', ['identity' => $user->nbm])->assertOk();

    expect($user->refresh()->password_reset_token)->not->toBeNull();
});

it('does not reveal whether an account exists when requesting reset', function () {
    $this->postJson('/password/reset/request', ['identity' => 'unknown@example.com'])
        ->assertOk()
        ->assertJson(['message' => 'Jika akun dan alamat email terdaftar, tautan reset telah dikirim.']);
});

it('rejects an expired reset token', function () {
    $user = User::query()->where('email', 'superadmin@example.com')->firstOrFail();
    $token = 'expired-reset-token';
    $user->forceFill(['password_reset_token' => hash('sha256', $token), 'password_reset_expires_at' => now()->subMinute()])->save();

    $this->postJson('/password/reset/'.$token, [
        'password' => 'newpassword123',
        'password_confirmation' => 'newpassword123',
    ])->assertUnprocessable();
});

it('updates the password with a valid reset token', function () {
    $user = User::query()->where('email', 'superadmin@example.com')->first();
    $token = 'valid-reset-token';
    $user->forceFill([
        'password_reset_token' => hash('sha256', $token),
        'password_reset_expires_at' => now()->addHour(),
    ])->save();
    $this->postJson('/password/reset/'.$token, [
        'password' => 'newpassword123',
        'password_confirmation' => 'newpassword123',
    ])->assertOk()->assertJson([
        'message' => 'Kata sandi berhasil diperbarui. Silakan masuk.',
    ]);
});
