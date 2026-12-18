<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sppd;
use App\Models\Pegawai;
use App\Models\lembaga;
use App\Models\Pemda;
use App\Models\DasarHukum;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class SppdController extends Controller
{
    /**
     * Menampilkan daftar SPPD
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $kodeLembaga = $user->kode_lembaga;
        $lembagaContext = null;

        if ($user->role === 'superadmin') {
            if ($request->has('kode_lembaga')) {
                $kodeLembaga = $request->kode_lembaga;
                $lembagaContext = Lembaga::where('kode_lembaga', $kodeLembaga)->firstOrFail();
            } else {
                return redirect()->route('lembaga.index')->with('error', 'Silakan pilih lembaga terlebih dahulu untuk mengelola SPPD.');
            }
        }

        $sppds = Sppd::with('pegawais')
            ->where('kode_lembaga', $kodeLembaga)
            ->where('jenis', 'sppd')
            ->orderBy('id', 'desc')
            ->get();

        // Rentang 10 tahun ke belakang untuk modal pemilihan tahun anggaran
        $currentYear = (int) date('Y');
        $tahunList = range($currentYear, $currentYear - 9);

        return view('sppd.index', compact('sppds', 'lembagaContext', 'tahunList'));
    }

    /**
     * Form Buat SPPD Baru
     */
    public function create(Request $request)
    {
        $user = Auth::user();
        $kodeLembaga = $user->kode_lembaga;
        $lembagaContext = null;

        if ($user->role === 'superadmin') {
            if ($request->has('kode_lembaga')) {
                $kodeLembaga = $request->kode_lembaga;
                $lembagaContext = Lembaga::where('kode_lembaga', $kodeLembaga)->firstOrFail();
            } else {
                return redirect()->route('lembaga.index');
            }
        }

        $pegawais = Pegawai::where('kode_lembaga', $kodeLembaga)->get();

        // Filter Pejabat: jabatan mengandung kata 'Kepala' (jabatan utama atau jabatan dalam kepegawaian)
        $pejabats = Pegawai::where('kode_lembaga', $kodeLembaga)
            ->where(function ($query) {
                $query->whereHas('jabatan', function ($jabatanQuery) {
                    $jabatanQuery->where('nama_jabatan', 'LIKE', '%Kepala%');
                })->orWhere('jabatan_kepegawaian', 'LIKE', '%Kepala%');
            })->get();

        $lembaga = Lembaga::where('kode_lembaga', $kodeLembaga)->first();

        // Rentang 10 tahun ke belakang
        $currentYear = (int) date('Y');
        $tahunList = range($currentYear, $currentYear - 9);

        // Ambil tahun anggaran dari request atau default tahun sekarang
        $tahunAnggaran = (int) ($request->get('tahun_anggaran') ?? $currentYear);
        if (!in_array($tahunAnggaran, $tahunList)) {
            $tahunAnggaran = $currentYear;
        }

        // Ambil Dasar Hukum yang berlaku untuk tahun anggaran tersebut
        $dasarHukumRecord = DasarHukum::where('kode_lembaga', $kodeLembaga)
            ->where('tahun_anggaran', $tahunAnggaran)
            ->first();

        $dasarHukumList = [];
        if ($dasarHukumRecord && !empty($dasarHukumRecord->dasar_hukum)) {
            $dasarHukumList = $dasarHukumRecord->dasar_hukum;
        } elseif ($tahunAnggaran === $currentYear && $lembaga && !empty($lembaga->dasar_hukum)) {
            $dasarHukumList = $lembaga->dasar_hukum;
        }

        $kodeKlasifikasiList = config('kode_klasifikasi', []);

        return view('sppd.create', compact(
            'pegawais',
            'pejabats',
            'lembaga',
            'lembagaContext',
            'tahunAnggaran',
            'tahunList',
            'dasarHukumList',
            'kodeKlasifikasiList'
        ));
    }

    /**
     * Proses Simpan SPPD Baru
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        // 1. VALIDASI DATA LENGKAP SESUAI FORM & DATABASE
        $request->validate([
            // Identitas Surat
            'kode_klasifikasi' => 'required|string|max:100',
            'nomor_surat_urut' => 'required|string|max:100',
            'kode_lembaga_surat' => 'required|string|max:100',
            'tahun_surat' => 'required|digits:4',
            'tahun_anggaran' => 'required|integer|digits:4',
            'tanggal_surat' => 'required|date',
            'tempat_terbit' => 'required|string|max:255',
            'pejabat_penerbit' => 'required|string|max:255',

            // Pegawai (Array)
            'pegawai_ids' => 'required|array',
            'pegawai_ids.*' => 'exists:pegawais,id',

            // Dasar & Tujuan
            'dasar_surat' => 'required|string',
            'maksud_tujuan' => 'required|string',

            // Pelaksanaan
            'asal_keberangkatan' => 'required|string|max:255',
            'tempat_tujuan' => 'required|string|max:255',
            'hari_pelaksanaan' => 'nullable|string|max:255',
            'waktu_pelaksanaan' => 'nullable|string|max:255',
            'tanggal_berangkat' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_berangkat',

            // Lain-lain
            'jenis_kendaraan' => 'required|string|max:255',
            'kode_rekening' => 'nullable|string|max:255',
            'instansi_tujuan' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        // 2. Hitung Lama Hari
        $start = Carbon::parse($request->tanggal_berangkat);
        $end = Carbon::parse($request->tanggal_kembali);
        $lama_hari = $end->diffInDays($start) + 1;

        // 3. Siapkan Data untuk Disimpan
        $data = $request->except(['pegawai_ids']); // Pisahkan array pegawai dari data utama

        // Handle Kode Lembaga for Superadmin
        if ($user->role === 'superadmin' && $request->has('kode_lembaga')) {
            $data['kode_lembaga'] = $request->kode_lembaga;
        } else {
            $data['kode_lembaga'] = $user->kode_lembaga;
        }

        $data['lama_hari'] = $lama_hari;
        $data['status'] = 'Baru';
        $data['jenis'] = 'sppd';
        $data['tahun_anggaran'] = (int) $request->tahun_anggaran;

        // Susun nomor surat lengkap dari 4 bagian.
        $data['kode_klasifikasi'] = trim($request->kode_klasifikasi);
        $data['nomor_surat_urut'] = trim($request->nomor_surat_urut);
        $data['kode_lembaga_surat'] = trim($request->kode_lembaga_surat);
        $data['tahun_surat'] = trim($request->tahun_surat);
        $data['nomor_surat'] = implode('/', [
            $data['kode_klasifikasi'],
            $data['nomor_surat_urut'],
            $data['kode_lembaga_surat'],
            $data['tahun_surat'],
        ]);

        // PENTING: Mengisi 'pegawai_id' (single) untuk memenuhi syarat database (Not Null)
        // Kita ambil pegawai pertama dari pilihan sebagai perwakilan di tabel utama
        $data['pegawai_id'] = $request->pegawai_ids[0];

        // 4. Simpan ke Database
        $sppd = Sppd::create($data);

        // 5. Simpan Relasi Many-to-Many (Pivot Table)
        $sppd->pegawais()->attach($request->pegawai_ids);

        // Redirect back with Kode Lembaga if superadmin
        if ($user->role === 'superadmin' && $request->has('kode_lembaga')) {
            return redirect()->route('sppd.index', ['kode_lembaga' => $request->kode_lembaga])->with('success', 'Surat Perintah Perjalanan Dinas berhasil dibuat.');
        }

        return redirect()->route('sppd.index')->with('success', 'Surat Perintah Perjalanan Dinas berhasil dibuat.');
    }

    /**
     * Form Edit SPPD
     */
    public function edit($id)
    {
        $user = Auth::user();

        $sppdQuery = Sppd::with('pegawais')->where('id', $id);

        if ($user->role !== 'superadmin') {
            $sppdQuery->where('kode_lembaga', $user->kode_lembaga);
        }

        $sppd = $sppdQuery->firstOrFail();

        // Determine context Kode Lembaga from the SPPD record itself
        $kodeLembaga = $sppd->kode_lembaga;

        $lembagaContext = null;
        if ($user->role === 'superadmin') {
            $lembagaContext = Lembaga::where('kode_lembaga', $kodeLembaga)->first();
        }

        $lembaga = Lembaga::where('kode_lembaga', $kodeLembaga)->first();

        $pegawais = Pegawai::where('kode_lembaga', $kodeLembaga)->get();

        $pejabats = Pegawai::where('kode_lembaga', $kodeLembaga)
            ->where(function ($query) {
                $query->whereHas('jabatan', function ($jabatanQuery) {
                    $jabatanQuery->where('nama_jabatan', 'LIKE', '%Kepala%');
                })->orWhere('jabatan_kepegawaian', 'LIKE', '%Kepala%');
            })->get();

        // Rentang 10 tahun ke belakang
        $currentYear = (int) date('Y');
        $tahunList = range($currentYear, $currentYear - 9);

        // Tahun anggaran SPPD (fallback ke tahun tanggal_surat jika null)
        $tahunAnggaran = $sppd->tahun_anggaran ?? (int) Carbon::parse($sppd->tanggal_surat)->year;

        // Ambil Dasar Hukum untuk tahun anggaran tersebut
        $dasarHukumRecord = DasarHukum::where('kode_lembaga', $kodeLembaga)
            ->where('tahun_anggaran', $tahunAnggaran)
            ->first();

        $dasarHukumList = [];
        if ($dasarHukumRecord && !empty($dasarHukumRecord->dasar_hukum)) {
            $dasarHukumList = $dasarHukumRecord->dasar_hukum;
        } elseif ($lembaga && !empty($lembaga->dasar_hukum)) {
            $dasarHukumList = $lembaga->dasar_hukum;
        }

        $parsedNomor = $this->parseNomorSurat($sppd->nomor_surat);
        $nomorParts = [
            'kode_klasifikasi' => $sppd->kode_klasifikasi ?: ($parsedNomor['kode_klasifikasi'] ?: '800.1.11.1'),
            'nomor_surat_urut' => $sppd->nomor_surat_urut ?: $parsedNomor['nomor_surat_urut'],
            'kode_lembaga_surat' => $sppd->kode_lembaga_surat ?: $parsedNomor['kode_lembaga_surat'],
            'tahun_surat' => $sppd->tahun_surat ?: ($parsedNomor['tahun_surat'] ?: date('Y')),
        ];
        $kodeKlasifikasiList = config('kode_klasifikasi', []);

        return view('sppd.edit', compact(
            'sppd',
            'pegawais',
            'pejabats',
            'lembaga',
            'lembagaContext',
            'tahunAnggaran',
            'tahunList',
            'dasarHukumList',
            'nomorParts',
            'kodeKlasifikasiList'
        ));
    }

    /**
     * Proses Update SPPD
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();

        // 1. VALIDASI ULANG
        $request->validate([
            'kode_klasifikasi' => 'required|string|max:100',
            'nomor_surat_urut' => 'required|string|max:100',
            'kode_lembaga_surat' => 'required|string|max:100',
            'tahun_surat' => 'required|digits:4',
            'tahun_anggaran' => 'required|integer|digits:4',
            'tanggal_surat' => 'required|date',
            'tempat_terbit' => 'required|string|max:255',
            'pejabat_penerbit' => 'required|string|max:255',
            'pegawai_ids' => 'required|array',
            'pegawai_ids.*' => 'exists:pegawais,id',
            'dasar_surat' => 'required|string',
            'maksud_tujuan' => 'required|string',
            'asal_keberangkatan' => 'required|string|max:255',
            'tempat_tujuan' => 'required|string|max:255',
            'hari_pelaksanaan' => 'nullable|string|max:255',
            'waktu_pelaksanaan' => 'nullable|string|max:255',
            'tanggal_berangkat' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_berangkat',
            'jenis_kendaraan' => 'required|string|max:255',
            'kode_rekening' => 'nullable|string|max:255',
            'instansi_tujuan' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $sppdQuery = Sppd::where('id', $id);
        if ($user->role !== 'superadmin') {
            $sppdQuery->where('kode_lembaga', $user->kode_lembaga);
        }
        $sppd = $sppdQuery->firstOrFail();

        // Hitung ulang lama hari
        $start = Carbon::parse($request->tanggal_berangkat);
        $end = Carbon::parse($request->tanggal_kembali);
        $lama_hari = $end->diffInDays($start) + 1;

        $data = $request->except(['pegawai_ids', '_token', '_method']);
        $data['lama_hari'] = $lama_hari;
        $data['tahun_anggaran'] = (int) $request->tahun_anggaran;

        // Susun ulang nomor surat lengkap dari 4 bagian.
        $data['kode_klasifikasi'] = trim($request->kode_klasifikasi);
        $data['nomor_surat_urut'] = trim($request->nomor_surat_urut);
        $data['kode_lembaga_surat'] = trim($request->kode_lembaga_surat);
        $data['tahun_surat'] = trim($request->tahun_surat);
        $data['nomor_surat'] = implode('/', [
            $data['kode_klasifikasi'],
            $data['nomor_surat_urut'],
            $data['kode_lembaga_surat'],
            $data['tahun_surat'],
        ]);

        // Update perwakilan pegawai_id di tabel utama
        $data['pegawai_id'] = $request->pegawai_ids[0];

        // 2. Update Data Utama
        $sppd->update($data);

        // 3. Sinkronisasi Relasi Pegawai
        $sppd->pegawais()->sync($request->pegawai_ids);

        if ($user->role === 'superadmin') {
            return redirect()->route('sppd.index', ['kode_lembaga' => $sppd->kode_lembaga])->with('success', 'Data SPPD berhasil diperbarui.');
        }

        return redirect()->route('sppd.index')->with('success', 'Data SPPD berhasil diperbarui.');
    }

    /**
     * Hapus SPPD
     */
    public function destroy($id)
    {
        $user = Auth::user();

        $sppdQuery = Sppd::where('id', $id);
        if ($user->role !== 'superadmin') {
            $sppdQuery->where('kode_lembaga', $user->kode_lembaga);
        }
        $sppd = $sppdQuery->firstOrFail();

        $kodeLembaga = $sppd->kode_lembaga;
        $sppd->delete();

        if ($user->role === 'superadmin') {
            return redirect()->route('sppd.index', ['kode_lembaga' => $kodeLembaga])->with('success', 'Data SPPD berhasil dihapus.');
        }

        return redirect()->route('sppd.index')->with('success', 'Data SPPD berhasil dihapus.');
    }

    /**
     * Cetak PDF (Base64 Logo + Multi Pegawai)
     */
    public function print($id)
    {
        $user = Auth::user();

        $sppdQuery = Sppd::with(['pegawais.jabatan', 'pegawais.pangkat', 'pegawais.golongan'])->where('id', $id);

        if ($user->role !== 'superadmin') {
            $sppdQuery->where('kode_lembaga', $user->kode_lembaga);
        }

        $sppd = $sppdQuery->firstOrFail();
        $kodeLembaga = $sppd->kode_lembaga;

        $lembaga = Lembaga::where('kode_lembaga', $kodeLembaga)->first();
        $pemda = Pemda::first();

        // Logic Logo Base64 (Hosting Support)
        $logo_base64 = null;
        if ($pemda && $pemda->logo) {
            $path = storage_path('app/public/' . $pemda->logo);
            if (file_exists($path)) {
                $type = pathinfo($path, PATHINFO_EXTENSION);
                $data = file_get_contents($path);
                $logo_base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
            }
        }

        // Logic Pejabat Penerbit
        $data_pejabat = Pegawai::with(['jabatan', 'pangkat'])
            ->where('kode_lembaga', $kodeLembaga)
            ->where('nama_pegawai', $sppd->pejabat_penerbit)
            ->first();

        $pejabat = $data_pejabat ? ($data_pejabat->jabatan->nama_jabatan ?? 'Kepala Lembaga') : 'Kepala Lembaga';
        $pangkat_pejabat = $data_pejabat ? ($data_pejabat->pangkat->nama_pangkat ?? '-') : '-';
        $jabatan_kepegawaian_pejabat = $data_pejabat ? ($data_pejabat->jabatan_kepegawaian ?? '') : '';
        $nip_pejabat = $data_pejabat ? $data_pejabat->nip : '-';
        if ($nip_pejabat === null || $nip_pejabat === '' || $nip_pejabat === 0 || $nip_pejabat === '0') {
            $nip_pejabat = '-';
        }

        // Logic Dasar Hukum berdasarkan Tahun Anggaran SPPD
        $tahunAnggaran = $sppd->tahun_anggaran ?? (int) Carbon::parse($sppd->tanggal_surat)->year;
        $dasarHukumRecord = DasarHukum::where('kode_lembaga', $kodeLembaga)
            ->where('tahun_anggaran', $tahunAnggaran)
            ->first();

        $defaultDasar = [];
        if ($dasarHukumRecord && !empty($dasarHukumRecord->dasar_hukum)) {
            $defaultDasar = $dasarHukumRecord->dasar_hukum;
        } elseif ($lembaga && !empty($lembaga->dasar_hukum)) {
            $defaultDasar = $lembaga->dasar_hukum;
        }

        Carbon::setLocale('id');

        $pdf = Pdf::loadView('sppd.print', compact(
            'sppd',
            'lembaga',
            'pemda',
            'pejabat',
            'pangkat_pejabat',
            'jabatan_kepegawaian_pejabat',
            'nip_pejabat',
            'logo_base64',
            'defaultDasar'
        ));

        $customPaper = array(0, 0, 609.4488, 935.433); // F4
        $pdf->setPaper($customPaper, 'portrait');

        return $pdf->stream('SPPD_' . str_replace('/', '_', $sppd->nomor_surat) . '.pdf');
    }

    /**
     * Pisahkan nomor surat lama (format kode/nomor/kode lembaga/tahun).
     */
    private function parseNomorSurat(?string $nomorSurat): array
    {
        $parts = array_map('trim', explode('/', (string) $nomorSurat));

        if (count($parts) >= 4) {
            $tahun = array_pop($parts);

            return [
                'kode_klasifikasi' => array_shift($parts),
                'nomor_surat_urut' => array_shift($parts),
                'kode_lembaga_surat' => implode('/', $parts),
                'tahun_surat' => preg_match('/^\d{4}$/', $tahun) ? $tahun : '',
            ];
        }

        if (count($parts) === 3) {
            return [
                'kode_klasifikasi' => $parts[0],
                'nomor_surat_urut' => $parts[1],
                'kode_lembaga_surat' => $parts[2],
                'tahun_surat' => '',
            ];
        }

        return [
            'kode_klasifikasi' => '',
            'nomor_surat_urut' => '',
            'kode_lembaga_surat' => '',
            'tahun_surat' => '',
        ];
    }
}
