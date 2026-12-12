<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Tampilkan form login (untuk halaman web).
     */
    public function showLogin(): Response|View|RedirectResponse
    {
        if (auth()->check()) {
            return redirect()->route('manage.dashboard');
        }

        return view('auth.login');
    }

    /**
     * Login dengan email atau NBM.
     */
    public function login(Request $request): JsonResponse|RedirectResponse
    {
        $request->validate([
            'identity' => 'required|string',
            'password' => 'required|string',
            'remember' => 'boolean',
        ]);

        $key = 'login:'.$request->ip().':'.hash('sha256', mb_strtolower($request->identity));

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            throw ValidationException::withMessages([
                'identity' => "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik.",
            ]);
        }

        $isEmail = filter_var($request->identity, FILTER_VALIDATE_EMAIL);
        $field = $isEmail ? 'email' : 'nbm';

        $user = User::query()->where($field, $request->identity)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            RateLimiter::hit($key, 300);
            throw ValidationException::withMessages([
                'identity' => 'Kredensial tidak valid.',
            ]);
        }

        if (! $user->canLogin()) {
            throw ValidationException::withMessages([
                'identity' => 'Akun nonaktif atau tidak lengkap.',
            ]);
        }

        RateLimiter::clear($key);

        Auth::login($user, $request->boolean('remember'));

        $request->session()->regenerate();

        return $request->expectsJson()
            ? response()->json([
                'message' => 'Login berhasil.',
                'user' => [
                    'id' => $user->getKey(),
                    'name' => $user->name,
                    'email' => $user->email,
                    'nbm' => $user->nbm,
                    'ortom_id' => $user->ortom_id,
                    'role' => $user->role?->name,
                ],
            ])
            : redirect()->intended('/manage');
    }

    /**
     * Logout.
     */
    public function logout(Request $request): JsonResponse|RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $request->expectsJson()
            ? response()->json(['message' => 'Logout berhasil.'])
            : redirect('/login');
    }

    /**
     * Ajukan akun baru (registrasi mandiri kader).
     */
    public function apply(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nbm' => 'required|string|max:25|unique:users,nbm',
            'email' => 'required|email|max:255|unique:users,email',
            'whatsapp_number' => 'nullable|string|max:20',
            'ortom_id' => ['required', Rule::exists('ortoms', 'id')->where('is_active', true)],
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'nbm' => $request->nbm,
            'email' => $request->email,
            'whatsapp_number' => $request->whatsapp_number,
            'ortom_id' => $request->ortom_id,
            'role_id' => Role::query()->where('name', 'kontributor')->value('id'),
            'password' => $request->password,
            'is_active' => false,
            'application_status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Pengajuan akun dikirim. Menunggu persetujuan Admin Ortom.',
            'user' => [
                'id' => $user->getKey(),
                'name' => $user->name,
                'nbm' => $user->nbm,
                'email' => $user->email,
                'application_status' => $user->application_status,
            ],
        ], 201);
    }

    /**
     * Dapatkan user yang sedang login.
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        return response()->json([
            'id' => $user->getKey(),
            'name' => $user->name,
            'email' => $user->email,
            'nbm' => $user->nbm,
            'ortom_id' => $user->ortom_id,
            'role' => $user->role?->name,
            'is_active' => $user->is_active,
        ]);
    }
}
