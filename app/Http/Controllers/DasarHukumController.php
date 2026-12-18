<?php

namespace App\Http\Controllers;

use App\Models\Lembaga;
use App\Models\DasarHukum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DasarHukumController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $lembaga = null;
        $selectedKodeLembaga = null;
        $lembagas = [];

        $currentYear = (int) date('Y');
        $tahunList = range($currentYear, $currentYear - 9);

        $selectedTahun = (int) ($request->get('tahun') ?? session('selected_tahun_anggaran', $currentYear));
        if (!in_array($selectedTahun, $tahunList)) {
            $selectedTahun = $currentYear;
        }
        session(['selected_tahun_anggaran' => $selectedTahun]);

        if ($user->role == 'admin_lembaga') {
            $lembaga = Lembaga::where('kode_lembaga', $user->kode_lembaga)->first();
            $selectedKodeLembaga = $user->kode_lembaga;
        } else {
            $lembagas = Lembaga::orderBy('nama_lembaga')->get();

            $selectedKodeLembaga = $request->get('kode_lembaga') ?? session('selected_kode_lembaga');
            if ($selectedKodeLembaga) {
                $lembaga = Lembaga::where('kode_lembaga', $selectedKodeLembaga)->first();
            }
        }

        $dasarHukumList = [];
        if ($lembaga) {
            $record = DasarHukum::where('kode_lembaga', $lembaga->kode_lembaga)
                ->where('tahun_anggaran', $selectedTahun)
                ->first();

            if ($record && !empty($record->dasar_hukum)) {
                $dasarHukumList = $record->dasar_hukum;
            } elseif ($selectedTahun === $currentYear && !empty($lembaga->dasar_hukum)) {
                $dasarHukumList = $lembaga->dasar_hukum;
            }
        }

        return view('admin.dasar_hukum.index', compact(
            'lembaga',
            'lembagas',
            'selectedKodeLembaga',
            'selectedTahun',
            'tahunList',
            'dasarHukumList'
        ));
    }

    public function getLembaga(Request $request)
    {
        $request->validate([
            'kode_lembaga' => 'required|string',
            'tahun' => 'nullable|integer',
        ]);

        $user = Auth::user();

        if ($user->role !== 'superadmin') {
            abort_unless(
                $user->role === 'admin_lembaga' && $user->kode_lembaga === $request->kode_lembaga,
                403,
                'Anda tidak memiliki akses ke lembaga lain.'
            );
        }

        $lembaga = Lembaga::where('kode_lembaga', $request->kode_lembaga)->first();

        if (!$lembaga) {
            return redirect()->route('dasar_hukum.index')
                ->with('error', 'Lembaga dengan Kode Lembaga "' . $request->kode_lembaga . '" tidak ditemukan.');
        }

        session(['selected_kode_lembaga' => $request->kode_lembaga]);
        if ($request->filled('tahun')) {
            session(['selected_tahun_anggaran' => (int) $request->tahun]);
        }

        return redirect()->route('dasar_hukum.index', [
            'kode_lembaga' => $request->kode_lembaga,
            'tahun' => $request->get('tahun', session('selected_tahun_anggaran', date('Y'))),
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'kode_lembaga' => 'required|string|exists:lembagas,kode_lembaga',
            'tahun_anggaran' => 'required|integer',
            'dasar_hukum' => 'nullable|array',
            'dasar_hukum.*' => 'nullable|string',
        ]);

        if ($user->role == 'admin_lembaga' && $user->kode_lembaga != $request->kode_lembaga) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit dasar hukum lembaga ini.');
        }

        $lembaga = Lembaga::where('kode_lembaga', $request->kode_lembaga)->firstOrFail();

        $dasarHukum = $request->dasar_hukum ? array_filter($request->dasar_hukum, function ($value) {
            return !is_null($value) && trim($value) !== '';
        }) : [];
        $dasarHukum = array_values($dasarHukum);

        DasarHukum::updateOrCreate(
            [
                'kode_lembaga' => $request->kode_lembaga,
                'tahun_anggaran' => (int) $request->tahun_anggaran,
            ],
            [
                'dasar_hukum' => $dasarHukum,
            ]
        );

        if ((int) $request->tahun_anggaran === (int) date('Y')) {
            $lembaga->update([
                'dasar_hukum' => $dasarHukum,
            ]);
        }

        session(['selected_tahun_anggaran' => (int) $request->tahun_anggaran]);
        if ($user->role == 'superadmin') {
            session(['selected_kode_lembaga' => $request->kode_lembaga]);
        }

        return redirect()->route('dasar_hukum.index', [
            'kode_lembaga' => $request->kode_lembaga,
            'tahun' => $request->tahun_anggaran,
        ])->with('success', 'Dasar Hukum Tahun Anggaran ' . $request->tahun_anggaran . ' berhasil diperbarui untuk ' . $lembaga->nama_lembaga . '.');
    }
}
