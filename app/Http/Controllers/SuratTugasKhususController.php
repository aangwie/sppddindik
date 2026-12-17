<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class SuratTugasKhususController extends Controller
{
    public function index()
    {
        // Menu ini khusus untuk sisi non admin (admin lembaga)
        if (Auth::user()->role !== 'admin_lembaga') {
            abort(403, 'Menu Surat Tugas Khusus hanya untuk admin lembaga.');
        }

        return view('surat_tugas_khusus.index');
    }
}
