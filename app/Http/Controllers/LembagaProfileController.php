<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\Lembaga;
use App\Models\User;
use App\Support\PasswordPolicy;
use App\Support\SessionSecurity;

class LembagaProfileController extends Controller
{
    public function index()
    {
        $user = User::findOrFail(Auth::id());
        $lembaga = Lembaga::where('kode_lembaga', $user->kode_lembaga)->firstOrFail();

        return view('lembaga.pengaturan', compact('user', 'lembaga'));
    }

    public function update(Request $request)
    {
        $user = User::findOrFail(Auth::id());
        $lembaga = Lembaga::where('kode_lembaga', $user->kode_lembaga)->firstOrFail();

        $emailChanged = $request->input('email') !== $user->email;
        $passwordChanged = $request->filled('password');
        $requiresCurrentPassword = $emailChanged || $passwordChanged;

        $validated = $request->validate([
            'nama_lembaga' => 'required|string|max:255',
            'lokasi_lembaga' => 'nullable|string|max:255',
            'alamat_lembaga' => 'required|string|max:2000',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'current_password' => [
                Rule::requiredIf($requiresCurrentPassword),
                'nullable',
                'current_password',
            ],
            'password' => ['nullable', 'confirmed', PasswordPolicy::rule()],
        ]);

        DB::transaction(function () use ($request, $user, $lembaga, $validated, $passwordChanged, $emailChanged) {
            $lembaga->update([
                'nama_lembaga' => $validated['nama_lembaga'],
                'lokasi_lembaga' => $validated['lokasi_lembaga'] ?? null,
                'alamat_lembaga' => $validated['alamat_lembaga'],
                'email_lembaga' => $validated['email'],
            ]);

            $userData = [
                'email' => $validated['email'],
                'name' => 'Admin ' . $validated['nama_lembaga'],
            ];

            if ($passwordChanged) {
                $userData['password'] = Hash::make($validated['password']);
            }

            $user->update($userData);

            if ($passwordChanged || $emailChanged) {
                SessionSecurity::invalidateOtherSessions($user, $request->session()->getId());
            }
        });

        return redirect()->back()->with('success', 'Profil lembaga dan akun login berhasil diperbarui!');
    }
}
