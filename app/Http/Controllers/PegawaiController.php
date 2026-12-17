<?php

namespace App\Http\Controllers;

use App\Models\Golongan;
use App\Models\Jabatan;
use App\Models\Pangkat;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PegawaiController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Pegawai::with(['jabatan', 'pangkat', 'golongan'])
            ->where('kode_lembaga', $user->kode_lembaga);

        if ($request->filled('search')) {
            $query->where('nama_pegawai', 'like', '%' . $request->search . '%');
        }

        $pegawais = $query->latest()->get();

        return view('pegawai.index', compact('pegawais'));
    }

    public function create()
    {
        $jabatans = Jabatan::all();
        $pangkats = Pangkat::all();
        $golongans = Golongan::all();

        return view('pegawai.create', compact('jabatans', 'pangkats', 'golongans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pegawai' => 'required',
            'jabatan_id' => 'required',
            'jabatan_kepegawaian' => 'nullable|string|max:255',
            'pangkat_id' => 'required',
            'golongan_id' => 'required',
        ]);

        Pegawai::create([
            'kode_lembaga' => Auth::user()->kode_lembaga,
            'nama_pegawai' => $request->nama_pegawai,
            'nip' => $request->nip,
            'jabatan_id' => $request->jabatan_id,
            'jabatan_kepegawaian' => $request->jabatan_kepegawaian,
            'pangkat_id' => $request->pangkat_id,
            'golongan_id' => $request->golongan_id,
        ]);

        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil disimpan');
    }

    public function edit($id)
    {
        $pegawai = Pegawai::where('id', $id)->where('kode_lembaga', Auth::user()->kode_lembaga)->firstOrFail();
        $jabatans = Jabatan::all();
        $pangkats = Pangkat::all();
        $golongans = Golongan::all();

        return view('pegawai.edit', compact('pegawai', 'jabatans', 'pangkats', 'golongans'));
    }

    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $pegawai->update([
            'nama_pegawai' => $request->nama_pegawai,
            'nip' => $request->nip,
            'jabatan_id' => $request->jabatan_id,
            'jabatan_kepegawaian' => $request->jabatan_kepegawaian,
            'pangkat_id' => $request->pangkat_id,
            'golongan_id' => $request->golongan_id,
        ]);
        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil diupdate');
    }

    public function destroy($id)
    {
        $pegawai = Pegawai::where('id', $id)->where('kode_lembaga', Auth::user()->kode_lembaga)->firstOrFail();
        $pegawai->delete();

        return redirect()->route('pegawai.index')->with('success', 'Data Pegawai berhasil dihapus.');
    }
}
