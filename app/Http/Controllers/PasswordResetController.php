<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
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

    public function sendResetLink(Request $request): JsonResponse|RedirectResponse
    {
        $request->validate([
            'identity' => 'required|string|max:255',
        ]);

        $isEmail = filter_var($request->identity, FILTER_VALIDATE_EMAIL);
        $field = $isEmail ? 'email' : 'nbm';
        $user = User::query()->where($field, $request->identity)->first();

        if (! $user) {
            $message = 'Jika akun dan alamat email terdaftar, tautan reset telah dikirim.';

            return $request->expectsJson()
                ? response()->json(['message' => $message], 200)
                : back()->with('status', $message);
        }

        $mailbox = config('mail.default');
        if ($mailbox === 'log' && app()->environment(['local', 'testing'])) {
            $message = 'MAIL_MAILER=log: tautan reset dicatat ke storage/logs/laravel.log di lingkungan lokal.';

            return $request->expectsJson()
                ? response()->json(['message' => $message])
                : back()->with('status', $message);
        }

        if (filter_var($user->email, FILTER_VALIDATE_EMAIL) === false) {
            abort(422, 'Akun tidak memiliki email reset yang valid.');
        }

        $token = Str::random(60);
        $user->forceFill([
            'password_reset_token' => hash('sha256', $token),
            'password_reset_expires_at' => now()->addHour(),
        ])->save();

        try {
            Mail::raw('Tautan reset password: '.route('password.reset', ['token' => $token]), function ($mail) use ($user): void {
                $mail->to($user->email)->subject('Reset Kata Sandi Portal Muhammadiyah');
            });
        } catch (\Throwable $exception) {
            $user->forceFill(['password_reset_token' => null, 'password_reset_expires_at' => null])->save();
            report($exception);
            abort(503, 'Email reset belum dapat dikirim. Coba lagi nanti.');
        }

        $message = 'Tautan reset dikirim ke email Anda.';

        return $request->expectsJson()
            ? response()->json(['message' => $message])
            : back()->with('status', $message);
    }

    public function showResetLink(Request $request, string $token): View
    {
        return view('auth.reset-password', compact('token'));
    }

    public function resetPassword(Request $request, string $token): JsonResponse|RedirectResponse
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

        $message = 'Kata sandi berhasil diperbarui. Silakan masuk.';

        return $request->expectsJson()
            ? response()->json(['message' => $message])
            : redirect()->route('login')->with('status', $message);
    }
}
