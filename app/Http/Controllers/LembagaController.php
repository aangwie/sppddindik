<?php

namespace App\Http\Controllers;

use App\Models\Lembaga;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LembagaController extends Controller
{
    public function index()
    {
        $lembagas = Lembaga::latest()->get();
        return view('admin.lembaga.index', compact('lembagas'));
    }

    public function edit($id)
    {
        $lembaga = Lembaga::findOrFail($id);
        return view('admin.lembaga.edit', compact('lembaga'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_lembaga' => 'required',
            'alamat_lembaga' => 'required',
        ]);

        $lembaga = Lembaga::findOrFail($id);
        $lembaga->update([
            'nama_lembaga' => $request->nama_lembaga,
            'alamat_lembaga' => $request->alamat_lembaga,
            'email_lembaga' => $request->email_lembaga,
        ]);

        return redirect()->route('lembaga.index')->with('success', 'Data Lembaga berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $lembaga = Lembaga::findOrFail($id);
        $kodeLembaga = $lembaga->kode_lembaga;

        DB::transaction(function () use ($lembaga, $kodeLembaga) {
            User::where('kode_lembaga', $kodeLembaga)->delete();
            $lembaga->delete();
        });

        return redirect()->route('lembaga.index')->with('success', 'Lembaga dan seluruh datanya berhasil dihapus permanen.');
    }

    public function resetPassword(Request $request, $id)
    {
        $lembaga = Lembaga::findOrFail($id);

        $request->validate([
            'new_password' => 'required|min:6|confirmed',
        ], [
            'new_password.required' => 'Password baru wajib diisi.',
            'new_password.min' => 'Password minimal 6 karakter.',
            'new_password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::where('kode_lembaga', $lembaga->kode_lembaga)->first();

        if (!$user) {
            return redirect()->route('lembaga.index')
                ->with('error', 'Akun admin untuk lembaga ini tidak ditemukan.');
        }

        $user->update([
            'password' => bcrypt($request->new_password),
        ]);

        return redirect()->route('lembaga.index')
            ->with('success', 'Password untuk ' . $lembaga->nama_lembaga . ' berhasil direset.');
    }
}
