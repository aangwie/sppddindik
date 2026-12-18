<?php

namespace App\Http\Controllers;

use App\Models\Lembaga;
use App\Models\User;
use App\Support\PasswordPolicy;
use App\Support\SessionSecurity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LembagaController extends Controller
{
    public function index()
    {
        Gate::authorize('manage', Lembaga::class);
        $lembagas = Lembaga::latest()->get();
        return view('admin.lembaga.index', compact('lembagas'));
    }

    public function edit($id)
    {
        Gate::authorize('manage', Lembaga::class);
        $lembaga = Lembaga::findOrFail($id);
        return view('admin.lembaga.edit', compact('lembaga'));
    }

    public function update(Request $request, $id)
    {
        Gate::authorize('manage', Lembaga::class);
        $validated = $request->validate([
            'nama_lembaga' => 'required|string|max:255',
            'alamat_lembaga' => 'required|string|max:2000',
            'email_lembaga' => 'nullable|email|max:255',
        ]);

        $lembaga = Lembaga::findOrFail($id);
        $lembaga->update([
            'nama_lembaga' => $validated['nama_lembaga'],
            'alamat_lembaga' => $validated['alamat_lembaga'],
            'email_lembaga' => $validated['email_lembaga'] ?? null,
        ]);

        return redirect()->route('lembaga.index')->with('success', 'Data Lembaga berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Gate::authorize('manage', Lembaga::class);
        $lembaga = Lembaga::findOrFail($id);
        $kodeLembaga = $lembaga->kode_lembaga;

        DB::transaction(function () use ($lembaga, $kodeLembaga) {
            $userIds = DB::table('users')->where('kode_lembaga', $kodeLembaga)->pluck('id');
            $emails = DB::table('users')->where('kode_lembaga', $kodeLembaga)->pluck('email');

            DB::table('sessions')->whereIn('user_id', $userIds)->delete();
            DB::table('password_reset_tokens')->whereIn('email', $emails)->delete();

            $sppdIds = DB::table('sppds')->where('kode_lembaga', $kodeLembaga)->pluck('id');
            DB::table('sppd_pegawai')->whereIn('sppd_id', $sppdIds)->delete();
            DB::table('sppds')->where('kode_lembaga', $kodeLembaga)->delete();

            DB::table('pegawais')->where('kode_lembaga', $kodeLembaga)->delete();

            $kopLogos = DB::table('kop_khusus')->where('kode_lembaga', $kodeLembaga)->pluck('logo')->filter();
            DB::table('kop_khusus')->where('kode_lembaga', $kodeLembaga)->delete();
            foreach ($kopLogos as $logo) {
                Storage::disk('public')->delete($logo);
            }

            DB::table('dasar_hukums')->where('kode_lembaga', $kodeLembaga)->delete();
            DB::table('users')->where('kode_lembaga', $kodeLembaga)->delete();
            $lembaga->delete();

            // Simpan tombstone agar kode lembaga yang sudah dihapus tidak bisa diklaim ulang.
            DB::table('lembaga_tombstones')->updateOrInsert(
                ['kode_lembaga' => $kodeLembaga],
                ['created_at' => now(), 'updated_at' => now()]
            );
        });

        return redirect()->route('lembaga.index')->with('success', 'Lembaga dan seluruh datanya berhasil dihapus permanen.');
    }

    public function resetPassword(Request $request, $id)
    {
        Gate::authorize('manage', Lembaga::class);
        $lembaga = Lembaga::findOrFail($id);

        $validated = $request->validate([
            'new_password' => ['required', 'confirmed', PasswordPolicy::rule()],
        ], [
            'new_password.required' => 'Password baru wajib diisi.',
            'new_password.min' => 'Password minimal 10 karakter.',
            'new_password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::where('kode_lembaga', $lembaga->kode_lembaga)->first();

        if (!$user) {
            return redirect()->route('lembaga.index')
                ->with('error', 'Akun admin untuk lembaga ini tidak ditemukan.');
        }

        DB::transaction(function () use ($user, $validated) {
            $user->forceFill([
                'password' => Hash::make($validated['new_password']),
            ])->save();

            DB::table('password_reset_tokens')->where('email', $user->email)->delete();
            SessionSecurity::invalidateAllSessions($user);
        });

        return redirect()->route('lembaga.index')
            ->with('success', 'Password untuk ' . $lembaga->nama_lembaga . ' berhasil direset.');
    }
}
