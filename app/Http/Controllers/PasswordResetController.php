<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function requestReset(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): JsonResponse
    {
        $request->validate([
            'identity' => 'required|string|max:255',
        ]);

        $isEmail = filter_var($request->identity, FILTER_VALIDATE_EMAIL);
        $field = $isEmail ? 'email' : 'nbm';
        $user = User::query()->where($field, $request->identity)->first();

        if (! $user) {
            return response()->json(['message' => 'Jika akun dan alamat email terdaftar, tautan reset telah dikirim.'], 200);
        }

        $token = Str::random(60);
        $user->forceFill([
            'password_reset_token' => hash('sha256', $token),
            'password_reset_expires_at' => now()->addHour(),
        ])->save();

        Mail::raw('Tautan reset password: '.route('password.reset-link', ['token' => $token]), fn ($mail) => [
            $mail->to($user->email)->subject('Reset Kata Sandi Portal Muhammadiyah'),
        ]);

        return response()->json(['message' => 'Tautan reset dikirim ke email Anda.']);
    }

    public function showResetLink(Request $request, string $token): View
    {
        return view('auth.reset-password', compact('token'));
    }

    public function resetPassword(Request $request, string $token): JsonResponse
    {
        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::query()
            ->where('password_reset_token', hash('sha256', $token))
            ->whereNotNull('password_reset_expires_at')
            ->where('password_reset_expires_at', '>', now())
            ->first();

        if (! $user) {
            abort(422, 'Tautan reset tidak valid atau telah kedaluwarsa.');
        }

        $user->update([
            'password' => $request->password,
            'password_reset_token' => null,
            'password_reset_expires_at' => null,
        ]);

        return response()->json(['message' => 'Kata sandi berhasil diperbarui. Silakan masuk.']);
    }
}
