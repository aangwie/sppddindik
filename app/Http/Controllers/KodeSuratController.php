<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lembaga;
use Illuminate\Support\Facades\Auth;

class KodeSuratController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $lembaga = Lembaga::where('kode_lembaga', $user->kode_lembaga)->firstOrFail();

        return view('lembaga.kode_surat', compact('lembaga'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'kode_surat' => 'required|string',
            'kode_lembaga_surat' => 'required|string',
        ]);

        $user = Auth::user();
        $lembaga = Lembaga::where('kode_lembaga', $user->kode_lembaga)->firstOrFail();

        $lembaga->update([
            'kode_surat' => $request->kode_surat,
            'kode_lembaga_surat' => $request->kode_lembaga_surat,
        ]);

        return redirect()->back()->with('success', 'Kode persuratan berhasil disimpan.');
    }
}
