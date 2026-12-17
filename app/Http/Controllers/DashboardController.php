<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Sppd;
use App\Models\Pegawai;
use App\Models\Lembaga;
use App\Models\Jabatan;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $tahun_ini = date('Y');

        if ($user->role == 'admin_lembaga') {
            $jumlah_surat = Sppd::where('kode_lembaga', $user->kode_lembaga)
                                ->whereYear('tanggal_surat', $tahun_ini)
                                ->count();

            $jumlah_pegawai = Pegawai::where('kode_lembaga', $user->kode_lembaga)->count();

            $jumlah_jabatan = Pegawai::where('kode_lembaga', $user->kode_lembaga)
                                     ->distinct('jabatan_id')
                                     ->count('jabatan_id');
        } else {
            $jumlah_surat = Lembaga::count();
            $jumlah_pegawai = Pegawai::count();
            $jumlah_jabatan = Jabatan::count();
        }

        return view('dashboard', compact('jumlah_surat', 'jumlah_pegawai', 'jumlah_jabatan'));
    }
}
