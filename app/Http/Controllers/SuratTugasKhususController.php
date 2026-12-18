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
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SuratTugasKhususController extends Controller
{
    private function validationRules(string $kodeLembaga): array
    {
        return [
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
            'pegawai_ids' => 'required|array|min:1',
            'pegawai_ids.*' => [
                'integer',
                Rule::exists('pegawais', 'id')->where(fn ($query) => $query->where('kode_lembaga', $kodeLembaga)),
            ],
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
        ];
    }

    private function buildPayload(array $validated, array $nomorParts, int $lamaHari): array
    {
        return [
            'kop_khusus_id' => $validated['kop_khusus_id'],
            'kode_klasifikasi' => $nomorParts[0],
            'nomor_surat_urut' => $nomorParts[1],
            'kode_lembaga_surat' => $nomorParts[2],
            'tahun_surat' => $nomorParts[3],
            'nomor_surat' => implode('/', $nomorParts),
            'tahun_anggaran' => (int) $validated['tahun_anggaran'],
            'tanggal_surat' => $validated['tanggal_surat'],
            'tempat_terbit' => $validated['tempat_terbit'],
            'pejabat_penerbit' => $validated['pejabat_penerbit'],
            'pegawai_id' => $validated['pegawai_ids'][0],
            'dasar_surat' => $validated['dasar_surat'],
            'maksud_tujuan' => $validated['maksud_tujuan'],
            'asal_keberangkatan' => $validated['asal_keberangkatan'],
            'tempat_tujuan' => $validated['tempat_tujuan'],
            'hari_pelaksanaan' => $validated['hari_pelaksanaan'] ?? null,
            'waktu_pelaksanaan' => $validated['waktu_pelaksanaan'] ?? null,
            'tanggal_berangkat' => $validated['tanggal_berangkat'],
            'tanggal_kembali' => $validated['tanggal_kembali'],
            'lama_hari' => $lamaHari,
            'jenis_kendaraan' => $validated['jenis_kendaraan'],
            'kode_rekening' => $validated['kode_rekening'] ?? null,
            'instansi_tujuan' => $validated['instansi_tujuan'] ?? null,
            'keterangan' => $validated['keterangan'] ?? null,
        ];
    }

    private function ensureUniqueNomor(string $nomor, string $kodeLembaga, ?int $ignoreId = null): void
    {
        $query = Sppd::where('kode_lembaga', $kodeLembaga)
            ->where('jenis', Sppd::JENIS_KHUSUS)
            ->where('nomor_surat', $nomor);

        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'nomor_surat_urut' => 'Nomor surat sudah digunakan pada lembaga ini.',
            ]);
        }
    }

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

        $kodeLembaga = Auth::user()->kode_lembaga;

        $validated = $request->validate($this->validationRules($kodeLembaga));

        $nomorParts = [
            trim((string) $validated['kode_klasifikasi']),
            trim((string) $validated['nomor_surat_urut']),
            trim((string) $validated['kode_lembaga_surat']),
            trim((string) $validated['tahun_surat']),
        ];
        $this->ensureUniqueNomor(implode('/', $nomorParts), $kodeLembaga);

        $start = Carbon::parse($validated['tanggal_berangkat']);
        $end = Carbon::parse($validated['tanggal_kembali']);
        $lamaHari = (int) $end->diffInDays($start) + 1;

        $payload = $this->buildPayload($validated, $nomorParts, $lamaHari);

        DB::transaction(function () use ($payload, $kodeLembaga, $validated) {
            $surat = new Sppd($payload);
            $surat->kode_lembaga = $kodeLembaga;
            $surat->jenis = Sppd::JENIS_KHUSUS;
            $surat->status = Sppd::STATUS_BARU;
            $surat->save();

            $surat->pegawais()->sync($validated['pegawai_ids']);
        });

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

        $sppd = Sppd::where('id', $id)
            ->where('kode_lembaga', $kodeLembaga)
            ->where('jenis', Sppd::JENIS_KHUSUS)
            ->firstOrFail();

        $validated = $request->validate($this->validationRules($kodeLembaga));

        $nomorParts = [
            trim((string) $validated['kode_klasifikasi']),
            trim((string) $validated['nomor_surat_urut']),
            trim((string) $validated['kode_lembaga_surat']),
            trim((string) $validated['tahun_surat']),
        ];
        $this->ensureUniqueNomor(implode('/', $nomorParts), $kodeLembaga, $sppd->id);

        $start = Carbon::parse($validated['tanggal_berangkat']);
        $end = Carbon::parse($validated['tanggal_kembali']);
        $lamaHari = (int) $end->diffInDays($start) + 1;

        $payload = $this->buildPayload($validated, $nomorParts, $lamaHari);

        DB::transaction(function () use ($sppd, $payload, $validated) {
            $sppd->fill($payload);
            $sppd->save();
            $sppd->pegawais()->sync($validated['pegawai_ids']);
        });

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

        DB::transaction(function () use ($sppd) {
            $sppd->pegawais()->detach();
            $sppd->delete();
        });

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
