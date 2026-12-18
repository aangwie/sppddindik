<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePegawaiRequest;
use App\Http\Requests\UpdatePegawaiRequest;
use App\Models\Golongan;
use App\Models\Jabatan;
use App\Models\Pangkat;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class PegawaiController extends Controller
{
    private function ensureAdminLembaga(): void
    {
        if (Auth::user()->role !== 'admin_lembaga') {
            abort(403, 'Menu Data Pegawai hanya untuk admin lembaga.');
        }
    }

    public function index(Request $request)
    {
        $this->ensureAdminLembaga();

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
        $this->ensureAdminLembaga();

        $jabatans = Jabatan::all();
        $pangkats = Pangkat::all();
        $golongans = Golongan::all();

        return view('pegawai.create', compact('jabatans', 'pangkats', 'golongans'));
    }

    public function store(StorePegawaiRequest $request)
    {
        $validated = $request->validated();

        Pegawai::create([
            'kode_lembaga' => Auth::user()->kode_lembaga,
            'nama_pegawai' => $validated['nama_pegawai'],
            'nip' => $validated['nip'] ?? null,
            'jabatan_id' => $validated['jabatan_id'],
            'jabatan_kepegawaian' => $validated['jabatan_kepegawaian'] ?? null,
            'pangkat_id' => $validated['pangkat_id'],
            'golongan_id' => $validated['golongan_id'],
        ]);

        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil disimpan');
    }

    public function edit($id)
    {
        $this->ensureAdminLembaga();

        $pegawai = Pegawai::where('id', $id)
            ->where('kode_lembaga', Auth::user()->kode_lembaga)
            ->firstOrFail();

        Gate::authorize('view', $pegawai);

        $jabatans = Jabatan::all();
        $pangkats = Pangkat::all();
        $golongans = Golongan::all();

        return view('pegawai.edit', compact('pegawai', 'jabatans', 'pangkats', 'golongans'));
    }

    public function update(UpdatePegawaiRequest $request, $id)
    {
        $pegawai = Pegawai::where('id', $id)
            ->where('kode_lembaga', Auth::user()->kode_lembaga)
            ->firstOrFail();

        Gate::authorize('update', $pegawai);

        $validated = $request->validated();

        $pegawai->update([
            'nama_pegawai' => $validated['nama_pegawai'],
            'nip' => $validated['nip'] ?? null,
            'jabatan_id' => $validated['jabatan_id'],
            'jabatan_kepegawaian' => $validated['jabatan_kepegawaian'] ?? null,
            'pangkat_id' => $validated['pangkat_id'],
            'golongan_id' => $validated['golongan_id'],
        ]);

        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil diupdate');
    }

    public function destroy($id)
    {
        $this->ensureAdminLembaga();

        $pegawai = Pegawai::where('id', $id)
            ->where('kode_lembaga', Auth::user()->kode_lembaga)
            ->firstOrFail();

        Gate::authorize('delete', $pegawai);

        $pegawai->delete();

        return redirect()->route('pegawai.index')->with('success', 'Data Pegawai berhasil dihapus.');
    }
}
