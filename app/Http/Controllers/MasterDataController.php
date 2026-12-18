<?php

namespace App\Http\Controllers;

use App\Models\Golongan;
use App\Models\Jabatan;
use App\Models\Pangkat;
use Illuminate\Http\Request;

class MasterDataController extends Controller
{
    // --- HALAMAN UTAMA (INDEX) ---
    public function index()
    {
        $golongans = Golongan::all();
        $jabatans = Jabatan::all();
        $pangkats = Pangkat::all();
        return view('admin.master.index', compact('golongans', 'jabatans', 'pangkats'));
    }

    // ==========================================
    // LOGIKA JABATAN
    // ==========================================
    public function storeJabatan(Request $request)
    {
        $validated = $request->validate(['nama_jabatan' => 'required|string|max:255']);
        Jabatan::create(['nama_jabatan' => $validated['nama_jabatan']]);
        return redirect()->route('master.index')->with('success', 'Jabatan berhasil ditambahkan.');
    }

    public function editJabatan($id)
    {
        $jabatan = Jabatan::findOrFail($id);
        return view('admin.master.edit_jabatan', compact('jabatan'));
    }

    public function updateJabatan(Request $request, $id)
    {
        $validated = $request->validate(['nama_jabatan' => 'required|string|max:255']);
        $jabatan = Jabatan::findOrFail($id);
        $jabatan->update(['nama_jabatan' => $validated['nama_jabatan']]);
        return redirect()->route('master.index')->with('success', 'Jabatan berhasil diperbarui.');
    }

    public function destroyJabatan($id)
    {
        Jabatan::findOrFail($id)->delete();
        return redirect()->route('master.index')->with('success', 'Jabatan berhasil dihapus.');
    }

    // ==========================================
    // LOGIKA PANGKAT
    // ==========================================
    public function storePangkat(Request $request)
    {
        $validated = $request->validate(['nama_pangkat' => 'required|string|max:255']);
        Pangkat::create(['nama_pangkat' => $validated['nama_pangkat']]);
        return redirect()->route('master.index')->with('success', 'Pangkat berhasil ditambahkan.');
    }

    public function editPangkat($id)
    {
        $pangkat = Pangkat::findOrFail($id);
        return view('admin.master.edit_pangkat', compact('pangkat'));
    }

    public function updatePangkat(Request $request, $id)
    {
        $validated = $request->validate(['nama_pangkat' => 'required|string|max:255']);
        $pangkat = Pangkat::findOrFail($id);
        $pangkat->update(['nama_pangkat' => $validated['nama_pangkat']]);
        return redirect()->route('master.index')->with('success', 'Pangkat berhasil diperbarui.');
    }

    public function destroyPangkat($id)
    {
        Pangkat::findOrFail($id)->delete();
        return redirect()->route('master.index')->with('success', 'Pangkat berhasil dihapus.');
    }

    // ==========================================
    // LOGIKA GOLONGAN
    // ==========================================
    public function storeGolongan(Request $request)
    {
        $validated = $request->validate(['nama_golongan' => 'required|string|max:255']);
        Golongan::create(['nama_golongan' => $validated['nama_golongan']]);
        return redirect()->route('master.index')->with('success', 'Golongan berhasil ditambahkan.');
    }

    public function editGolongan($id)
    {
        $golongan = Golongan::findOrFail($id);
        return view('admin.master.edit_golongan', compact('golongan'));
    }

    public function updateGolongan(Request $request, $id)
    {
        $validated = $request->validate(['nama_golongan' => 'required|string|max:255']);
        $golongan = Golongan::findOrFail($id);
        $golongan->update(['nama_golongan' => $validated['nama_golongan']]);
        return redirect()->route('master.index')->with('success', 'Golongan berhasil diperbarui.');
    }

    public function destroyGolongan($id)
    {
        Golongan::findOrFail($id)->delete();
        return redirect()->route('master.index')->with('success', 'Golongan berhasil dihapus.');
    }
}
