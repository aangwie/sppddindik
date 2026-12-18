<?php

namespace App\Http\Controllers;

use App\Models\DasarHukum;
use App\Models\KopKhusus;
use App\Models\Lembaga;
use App\Models\Pegawai;
use App\Models\Pemda;
use App\Models\Sppd;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class SuratTugasKhususController extends Controller
{
    private function ensureAdminLembaga(): void
    {
        if (Auth::user()->role !== 'admin_lembaga') {
            abort(403, 'Menu Surat Tugas Khusus hanya untuk admin lembaga.');
        }
    }

    public function index()
    {
        $this->ensureAdminLembaga();

        $kodeLembaga = Auth::user()->kode_lembaga;

        $suratTugasKhususes = Sppd::with(['pegawais', 'kopKhusus'])
            ->where('kode_lembaga', $kodeLembaga)
            ->where('jenis', 'khusus')
            ->orderBy('id', 'desc')
            ->get();

        $kopKhususes = KopKhusus::where('kode_lembaga', $kodeLembaga)
            ->latest()
            ->get();

        $currentYear = (int) date('Y');
        $tahunList = range($currentYear, $currentYear - 9);

        return view('surat_tugas_khusus.index', compact(
            'suratTugasKhususes',
            'kopKhususes',
            'tahunList'
        ));
    }

    public function create(Request $request)
    {
        $this->ensureAdminLembaga();

        $kodeLembaga = Auth::user()->kode_lembaga;

        $kopKhusus = KopKhusus::where('kode_lembaga', $kodeLembaga)
            ->where('id', $request->get('kop_khusus_id'))
            ->first();

        if (!$kopKhusus) {
            return redirect()->route('surat_tugas_khusus.index')
                ->with('error', 'Pilih KOP surat khusus terlebih dahulu sebelum membuat surat tugas khusus.');
        }

        $pegawais = Pegawai::where('kode_lembaga', $kodeLembaga)->get();

        $pejabats = Pegawai::where('kode_lembaga', $kodeLembaga)
            ->where(function ($query) {
                $query->whereHas('jabatan', function ($jabatanQuery) {
                    $jabatanQuery->where(function ($q) {
                        $q->where('nama_jabatan', 'LIKE', '%Kepala%')
                            ->orWhere('nama_jabatan', 'LIKE', '%Sekretaris%');
                    });
                })->orWhere('jabatan_kepegawaian', 'LIKE', '%Kepala%')
                    ->orWhere('jabatan_kepegawaian', 'LIKE', '%Sekretaris%');
            })->get();

        $lembaga = Lembaga::where('kode_lembaga', $kodeLembaga)->first();

        $currentYear = (int) date('Y');
        $tahunList = range($currentYear, $currentYear - 9);

        $tahunAnggaran = (int) ($request->get('tahun_anggaran') ?? $currentYear);
        if (!in_array($tahunAnggaran, $tahunList)) {
            $tahunAnggaran = $currentYear;
        }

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

        return view('surat_tugas_khusus.create', compact(
            'kopKhusus',
            'pegawais',
            'pejabats',
            'lembaga',
            'tahunAnggaran',
            'tahunList',
            'dasarHukumList',
            'kodeKlasifikasiList'
        ));
    }

    public function store(Request $request)
    {
        $this->ensureAdminLembaga();

        $user = Auth::user();
        $kodeLembaga = $user->kode_lembaga;

        $request->validate([
            'kop_khusus_id' => [
                'required',
                Rule::exists('kop_khusus', 'id')->where(fn ($query) => $query->where('kode_lembaga', $kodeLembaga)),
            ],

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

        $start = Carbon::parse($request->tanggal_berangkat);
        $end = Carbon::parse($request->tanggal_kembali);
        $lama_hari = $end->diffInDays($start) + 1;

        $data = $request->except(['pegawai_ids']);
        $data['kode_lembaga'] = $kodeLembaga;
        $data['jenis'] = 'khusus';
        $data['lama_hari'] = $lama_hari;
        $data['status'] = 'Baru';
        $data['tahun_anggaran'] = (int) $request->tahun_anggaran;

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

        $data['pegawai_id'] = $request->pegawai_ids[0];

        $surat = Sppd::create($data);
        $surat->pegawais()->attach($request->pegawai_ids);

        return redirect()->route('surat_tugas_khusus.index')
            ->with('success', 'Surat Tugas Khusus berhasil dibuat.');
    }

    public function edit($id)
    {
        $this->ensureAdminLembaga();

        $kodeLembaga = Auth::user()->kode_lembaga;

        $sppd = Sppd::with(['pegawais', 'kopKhusus'])
            ->where('id', $id)
            ->where('kode_lembaga', $kodeLembaga)
            ->where('jenis', 'khusus')
            ->firstOrFail();

        $lembaga = Lembaga::where('kode_lembaga', $kodeLembaga)->first();

        $pegawais = Pegawai::where('kode_lembaga', $kodeLembaga)->get();

        $pejabats = Pegawai::where('kode_lembaga', $kodeLembaga)
            ->where(function ($query) {
                $query->whereHas('jabatan', function ($jabatanQuery) {
                    $jabatanQuery->where(function ($q) {
                        $q->where('nama_jabatan', 'LIKE', '%Kepala%')
                            ->orWhere('nama_jabatan', 'LIKE', '%Sekretaris%');
                    });
                })->orWhere('jabatan_kepegawaian', 'LIKE', '%Kepala%')
                    ->orWhere('jabatan_kepegawaian', 'LIKE', '%Sekretaris%');
            })->get();

        $kopKhususes = KopKhusus::where('kode_lembaga', $kodeLembaga)
            ->latest()
            ->get();

        $kopKhusus = $sppd->kopKhusus;

        $currentYear = (int) date('Y');
        $tahunList = range($currentYear, $currentYear - 9);

        $tahunAnggaran = $sppd->tahun_anggaran ?? (int) Carbon::parse($sppd->tanggal_surat)->year;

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

        return view('surat_tugas_khusus.edit', compact(
            'sppd',
            'pegawais',
            'pejabats',
            'lembaga',
            'kopKhusus',
            'kopKhususes',
            'tahunAnggaran',
            'tahunList',
            'dasarHukumList',
            'nomorParts',
            'kodeKlasifikasiList'
        ));
    }

    public function update(Request $request, $id)
    {
        $this->ensureAdminLembaga();

        $kodeLembaga = Auth::user()->kode_lembaga;

        $request->validate([
            'kop_khusus_id' => [
                'required',
                Rule::exists('kop_khusus', 'id')->where(fn ($query) => $query->where('kode_lembaga', $kodeLembaga)),
            ],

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

        $sppd = Sppd::where('id', $id)
            ->where('kode_lembaga', $kodeLembaga)
            ->where('jenis', 'khusus')
            ->firstOrFail();

        $start = Carbon::parse($request->tanggal_berangkat);
        $end = Carbon::parse($request->tanggal_kembali);
        $lama_hari = $end->diffInDays($start) + 1;

        $data = $request->except(['pegawai_ids', '_token', '_method']);
        $data['jenis'] = 'khusus';
        $data['lama_hari'] = $lama_hari;
        $data['tahun_anggaran'] = (int) $request->tahun_anggaran;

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

        $data['pegawai_id'] = $request->pegawai_ids[0];

        $sppd->update($data);
        $sppd->pegawais()->sync($request->pegawai_ids);

        return redirect()->route('surat_tugas_khusus.index')
            ->with('success', 'Data Surat Tugas Khusus berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $this->ensureAdminLembaga();

        $sppd = Sppd::where('id', $id)
            ->where('kode_lembaga', Auth::user()->kode_lembaga)
            ->where('jenis', 'khusus')
            ->firstOrFail();

        $sppd->delete();

        return redirect()->route('surat_tugas_khusus.index')
            ->with('success', 'Data Surat Tugas Khusus berhasil dihapus.');
    }

    public function print($id)
    {
        $this->ensureAdminLembaga();

        $kodeLembaga = Auth::user()->kode_lembaga;

        $sppd = Sppd::with(['pegawais.jabatan', 'pegawais.pangkat', 'pegawais.golongan'])
            ->where('id', $id)
            ->where('kode_lembaga', $kodeLembaga)
            ->where('jenis', 'khusus')
            ->firstOrFail();

        $lembaga = Lembaga::where('kode_lembaga', $kodeLembaga)->first();
        $pemda = Pemda::first();
        $kopKhusus = KopKhusus::where('kode_lembaga', $kodeLembaga)
            ->where('id', $sppd->kop_khusus_id)
            ->first();

        $logo_base64 = null;
        $logoPath = null;

        if ($kopKhusus && $kopKhusus->logo) {
            $logoPath = storage_path('app/public/' . $kopKhusus->logo);
        } elseif ($pemda && $pemda->logo) {
            $logoPath = storage_path('app/public/' . $pemda->logo);
        }

        if ($logoPath && file_exists($logoPath)) {
            $type = pathinfo($logoPath, PATHINFO_EXTENSION);
            $data = file_get_contents($logoPath);
            $logo_base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        }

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

        $pdf = Pdf::loadView('surat_tugas_khusus.print', compact(
            'sppd',
            'lembaga',
            'pemda',
            'kopKhusus',
            'pejabat',
            'pangkat_pejabat',
            'jabatan_kepegawaian_pejabat',
            'nip_pejabat',
            'logo_base64',
            'defaultDasar'
        ));

        $customPaper = array(0, 0, 609.4488, 935.433); // F4
        $pdf->setPaper($customPaper, 'portrait');

        return $pdf->stream('Surat_Tugas_Khusus_' . str_replace('/', '_', $sppd->nomor_surat) . '.pdf');
    }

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
