<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\User;
use App\Support\PasswordPolicy;
use App\Support\SessionSecurity;

class ForgotPasswordController extends Controller
{
    private const TOKEN_LIFETIME_MINUTES = 60;

    // 1. Tampilkan Form Input Email
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    // 2. Proses Kirim Link ke Email
    public function sendResetLinkEmail(Request $request)
    {
        // Jangan gunakan aturan exists agar tidak membocorkan email terdaftar.
        $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $email = trim((string) $request->email);
        $genericMessage = 'Jika email tersebut terdaftar, tautan reset password telah dikirim. Periksa kotak masuk Anda.';

        try {
            $user = User::where('email', $email)->first();

            if ($user) {
                $rawToken = Str::random(64);

                DB::table('password_reset_tokens')->updateOrInsert(
                    ['email' => $user->email],
                    [
                        'token' => Hash::make($rawToken),
                        'created_at' => now(),
                        'expires_at' => now()->addMinutes(self::TOKEN_LIFETIME_MINUTES),
                    ]
                );

                Mail::send('auth.email_reset', ['token' => $rawToken], function ($message) use ($user) {
                    $message->to($user->email);
                    $message->subject('Reset Password Aplikasi SPPD');
                });
            }
        } catch (\Throwable $e) {
            Log::error('Gagal memproses email reset password.', [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
            ]);
        }

        // Respons selalu sama (sukses maupun email tidak ditemukan / SMTP gagal).
        return back()->with('success', $genericMessage);
    }

    // 3. Tampilkan Form Ganti Password (setelah klik link email)
    public function showResetForm($token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    // 4. Proses Simpan Password Baru
    public function reset(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'token' => ['required', 'string', 'max:255'],
            'password' => ['required', 'confirmed', PasswordPolicy::rule()],
        ]);

        $email = trim((string) $request->email);
        $row = DB::table('password_reset_tokens')->where('email', $email)->first();

        $invalid = !$row || !Hash::check((string) $request->token, $row->token);

        if (!$invalid) {
            $expiresAt = $row->expires_at
                ? Carbon::parse($row->expires_at)
                : ($row->created_at ? Carbon::parse($row->created_at)->addMinutes(self::TOKEN_LIFETIME_MINUTES) : null);

            if (!$expiresAt || $expiresAt->isPast()) {
                $invalid = true;
                DB::table('password_reset_tokens')->where('email', $email)->delete();
            }
        }

        if ($invalid) {
            return back()->withInput($request->only('email'))
                ->with('error', 'Token tidak valid atau sudah kedaluwarsa.');
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            return back()->withInput($request->only('email'))
                ->with('error', 'Token tidak valid atau sudah kedaluwarsa.');
        }

        try {
            DB::transaction(function () use ($email, $request, $user) {
                $locked = DB::table('password_reset_tokens')
                    ->where('email', $email)
                    ->lockForUpdate()
                    ->first();

                if (!$locked || !Hash::check((string) $request->token, $locked->token)) {
                    throw new \RuntimeException('invalid-token');
                }

                $user->forceFill([
                    'password' => Hash::make($request->password),
                ])->save();

                DB::table('password_reset_tokens')->where('email', $email)->delete();
                SessionSecurity::invalidateAllSessions($user);
            });
        } catch (\RuntimeException $e) {
            return back()->withInput($request->only('email'))
                ->with('error', 'Token tidak valid atau sudah kedaluwarsa.');
        }

        return redirect()->route('login')->with('success', 'Password berhasil diubah! Silakan login.');
    }
}
