<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Lembaga;
use App\Models\Pemda;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Support\PasswordPolicy;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showRegister()
    {
        abort_unless(config('app.allow_public_registration', true), 403, 'Registrasi publik sedang dinonaktifkan.');

        return view('auth.register');
    }

    public function register(Request $request)
    {
        abort_unless(config('app.allow_public_registration', true), 403, 'Registrasi publik sedang dinonaktifkan.');

        $tombstonedCodes = DB::table('lembaga_tombstones')->pluck('kode_lembaga')->all();

        $request->validate([
            'kode_lembaga' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Za-z0-9._-]+$/',
                Rule::unique('users', 'kode_lembaga'),
                Rule::unique('lembagas', 'kode_lembaga'),
                Rule::notIn($tombstonedCodes),
            ],
            'nama_lembaga' => 'required|string|max:255',
            'alamat_lembaga' => 'required|string|max:2000',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => ['required', 'confirmed', PasswordPolicy::rule()],
        ], [
            'kode_lembaga.required' => 'Kode Lembaga wajib diisi.',
            'kode_lembaga.max' => 'Kode Lembaga maksimal 50 karakter.',
            'kode_lembaga.regex' => 'Kode Lembaga hanya boleh berisi huruf, angka, titik, strip, dan garis bawah.',
            'kode_lembaga.unique' => 'Kode Lembaga ini sudah terdaftar. Silakan login.',
            'kode_lembaga.not_in' => 'Kode Lembaga ini tidak dapat digunakan kembali.',
            'nama_lembaga.required' => 'Nama Lembaga wajib diisi.',
            'alamat_lembaga.required' => 'Alamat Lembaga wajib diisi.',
            'name.required' => 'Nama Admin wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar. Gunakan email lain.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        try {
            DB::transaction(function () use ($request) {
                Lembaga::create([
                    'kode_lembaga' => $request->kode_lembaga,
                    'nama_lembaga' => $request->nama_lembaga,
                    'alamat_lembaga' => $request->alamat_lembaga,
                    'email_lembaga' => $request->email,
                ]);

                User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'role' => 'admin_lembaga',
                    'kode_lembaga' => $request->kode_lembaga,
                ]);
            });

            return redirect()->route('login')->with('success', 'Registrasi Lembaga Berhasil! Silakan Login.');
        } catch (\Exception $e) {
            return back()->withErrors(['msg' => 'Terjadi kesalahan saat menyimpan data. Silakan coba lagi.'])->withInput();
        }
    }

    public function showLogin()
    {
        $pemda = Pemda::first();
        return view('auth.login', compact('pemda'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'login'    => 'required|string|max:255',
            'password' => 'required|string',
        ]);

        $login_type = filter_var($request->input('login'), FILTER_VALIDATE_EMAIL) ? 'email' : 'kode_lembaga';

        $credentials = [
            $login_type => $request->input('login'),
            'password'  => $request->input('password'),
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'login' => 'Email/Kode Lembaga atau password salah.',
        ])->withInput($request->only('login'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
