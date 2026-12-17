<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\Lembaga;
use App\Models\User;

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
        $request->validate([
            'nama_lembaga' => 'required|string|max:255',
            'lokasi_lembaga' => 'nullable|string|max:255',
            'alamat_lembaga' => 'required|string',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'password' => 'nullable|min:6|confirmed',
        ]);

        $user = User::findOrFail(Auth::id());
        $lembaga = Lembaga::where('kode_lembaga', $user->kode_lembaga)->firstOrFail();

        DB::transaction(function () use ($request, $user, $lembaga) {
            $lembaga->update([
                'nama_lembaga' => $request->nama_lembaga,
                'lokasi_lembaga' => $request->lokasi_lembaga,
                'alamat_lembaga' => $request->alamat_lembaga,
                'email_lembaga' => $request->email,
            ]);

            $userData = [
                'email' => $request->email,
                'name' => 'Admin ' . $request->nama_lembaga,
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $user->update($userData);
        });

        return redirect()->back()->with('success', 'Profil lembaga dan akun login berhasil diperbarui!');
    }
}
