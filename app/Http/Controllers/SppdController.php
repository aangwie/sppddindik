<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use App\Models\Sppd;
use App\Models\Pegawai;
use App\Models\Lembaga;
use App\Models\Pemda;
use App\Models\DasarHukum;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class SppdController extends Controller
{
    private function ensureRoleAllowed(): void
    {
        if (!in_array(Auth::user()->role, ['admin_lembaga', 'superadmin'], true)) {
            abort(403);
        }
    }

    private function validationRules(string $kodeLembaga): array
    {
        return [
            // Identitas Surat
            'kode_klasifikasi' => 'required|string|max:100',
            'nomor_surat_urut' => 'required|string|max:100',
            'kode_lembaga_surat' => 'required|string|max:100',
            'tahun_surat' => 'required|digits:4',
            'tahun_anggaran' => 'required|integer|digits:4',
            'tanggal_surat' => 'required|date',
            'tempat_terbit' => 'required|string|max:255',
            'pejabat_penerbit' => 'required|string|max:255',

            // Pegawai (hanya boleh dari lembaga yang sama)
            'pegawai_ids' => 'required|array|min:1',
            'pegawai_ids.*' => [
                'integer',
                Rule::exists('pegawais', 'id')->where(fn ($query) => $query->where('kode_lembaga', $kodeLembaga)),
            ],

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
        ];
    }

    private function buildPayload(array $validated, array $nomorParts, int $lamaHari): array
    {
        return [
            'nomor_surat' => implode('/', $nomorParts),
            'kode_klasifikasi' => $nomorParts[0],
            'nomor_surat_urut' => $nomorParts[1],
            'kode_lembaga_surat' => $nomorParts[2],
            'tahun_surat' => $nomorParts[3],
            'tahun_anggaran' => (int) $validated['tahun_anggaran'],
            'tanggal_surat' => $validated['tanggal_surat'],
            'tempat_terbit' => $validated['tempat_terbit'],
            'pejabat_penerbit' => $validated['pejabat_penerbit'],
            'pegawai_id' => $validated['pegawai_ids'][0],
            'maksud_tujuan' => $validated['maksud_tujuan'],
            'dasar_surat' => $validated['dasar_surat'],
            'instansi_tujuan' => $validated['instansi_tujuan'] ?? null,
            'kode_rekening' => $validated['kode_rekening'] ?? null,
            'keterangan' => $validated['keterangan'] ?? null,
            'asal_keberangkatan' => $validated['asal_keberangkatan'],
            'tempat_tujuan' => $validated['tempat_tujuan'],
            'jenis_kendaraan' => $validated['jenis_kendaraan'],
            'lama_hari' => $lamaHari,
            'tanggal_berangkat' => $validated['tanggal_berangkat'],
            'tanggal_kembali' => $validated['tanggal_kembali'],
            'hari_pelaksanaan' => $validated['hari_pelaksanaan'] ?? null,
            'waktu_pelaksanaan' => $validated['waktu_pelaksanaan'] ?? null,
        ];
    }

    private function nomorParts(Request $request): array
    {
        return [
            trim((string) $request->input('kode_klasifikasi')),
            trim((string) $request->input('nomor_surat_urut')),
            trim((string) $request->input('kode_lembaga_surat')),
            trim((string) $request->input('tahun_surat')),
        ];
    }

    private function ensureUniqueNomorSurat(string $nomor, string $kodeLembaga, string $jenis, ?int $ignoreId = null): void
    {
        $query = Sppd::where('kode_lembaga', $kodeLembaga)
            ->where('jenis', $jenis)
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

    /**
     * Menampilkan daftar SPPD
     */
    public function index(Request $request)
    {
        $this->ensureRoleAllowed();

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

        $sppds = Sppd::with(['pegawais' => function ($query) use ($kodeLembaga) {
                $query->where('pegawais.kode_lembaga', $kodeLembaga);
            }])
            ->where('kode_lembaga', $kodeLembaga)
            ->where('jenis', Sppd::JENIS_SPPD)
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
        $this->ensureRoleAllowed();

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
        $this->ensureRoleAllowed();
        $user = Auth::user();

        if ($user->role === 'superadmin') {
            $tenant = $request->validate([
                'kode_lembaga' => 'required|string|exists:lembagas,kode_lembaga',
            ]);
            $kodeLembaga = $tenant['kode_lembaga'];
        } else {
            $kodeLembaga = $user->kode_lembaga;
            abort_unless($kodeLembaga, 403);
        }

        $validated = $request->validate($this->validationRules($kodeLembaga));
        $nomorParts = $this->nomorParts($request);
        $nomorSurat = implode('/', $nomorParts);

        $this->ensureUniqueNomorSurat($nomorSurat, $kodeLembaga, Sppd::JENIS_SPPD);

        $start = Carbon::parse($validated['tanggal_berangkat']);
        $end = Carbon::parse($validated['tanggal_kembali']);
        $lamaHari = (int) $end->diffInDays($start) + 1;

        $payload = $this->buildPayload($validated, $nomorParts, $lamaHari);

        DB::transaction(function () use ($payload, $kodeLembaga, $validated) {
            $sppd = new Sppd($payload);
            $sppd->kode_lembaga = $kodeLembaga;
            $sppd->jenis = Sppd::JENIS_SPPD;
            $sppd->status = Sppd::STATUS_BARU;
            $sppd->save();

            $sppd->pegawais()->sync($validated['pegawai_ids']);
        });

        if ($user->role === 'superadmin') {
            return redirect()->route('sppd.index', ['kode_lembaga' => $kodeLembaga])->with('success', 'Surat Perintah Perjalanan Dinas berhasil dibuat.');
        }

        return redirect()->route('sppd.index')->with('success', 'Surat Perintah Perjalanan Dinas berhasil dibuat.');
    }

    /**
     * Form Edit SPPD
     */
    public function edit($id)
    {
        $this->ensureRoleAllowed();
        $user = Auth::user();

        $sppd = Sppd::where('id', $id)->where('jenis', Sppd::JENIS_SPPD)->firstOrFail();

        if ($user->role !== 'superadmin' && $sppd->kode_lembaga !== $user->kode_lembaga) {
            abort(403);
        }

        Gate::authorize('view', $sppd);

        $sppd->load(['pegawais' => function ($query) use ($sppd) {
            $query->where('pegawais.kode_lembaga', $sppd->kode_lembaga);
        }]);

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
        $this->ensureRoleAllowed();
        $user = Auth::user();

        $sppdQuery = Sppd::where('id', $id)->where('jenis', Sppd::JENIS_SPPD);
        if ($user->role !== 'superadmin') {
            $sppdQuery->where('kode_lembaga', $user->kode_lembaga);
        }
        $sppd = $sppdQuery->firstOrFail();

        Gate::authorize('update', $sppd);

        $kodeLembaga = $sppd->kode_lembaga;
        $validated = $request->validate($this->validationRules($kodeLembaga));

        $nomorParts = $this->nomorParts($request);
        $nomorSurat = implode('/', $nomorParts);
        $this->ensureUniqueNomorSurat($nomorSurat, $kodeLembaga, Sppd::JENIS_SPPD, $sppd->id);

        $start = Carbon::parse($validated['tanggal_berangkat']);
        $end = Carbon::parse($validated['tanggal_kembali']);
        $lamaHari = (int) $end->diffInDays($start) + 1;

        $payload = $this->buildPayload($validated, $nomorParts, $lamaHari);

        // Hanya kolom yang ada di $fillable yang diisi. kode_lembaga, jenis, dan status tidak dapat diubah dari request.
        DB::transaction(function () use ($sppd, $payload, $validated) {
            $sppd->fill($payload);
            $sppd->save();
            $sppd->pegawais()->sync($validated['pegawai_ids']);
        });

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
        $this->ensureRoleAllowed();
        $user = Auth::user();

        $sppdQuery = Sppd::where('id', $id)->where('jenis', Sppd::JENIS_SPPD);
        if ($user->role !== 'superadmin') {
            $sppdQuery->where('kode_lembaga', $user->kode_lembaga);
        }
        $sppd = $sppdQuery->firstOrFail();

        Gate::authorize('delete', $sppd);

        $kodeLembaga = $sppd->kode_lembaga;

        DB::transaction(function () use ($sppd) {
            $sppd->pegawais()->detach();
            $sppd->delete();
        });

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
        $this->ensureRoleAllowed();
        $user = Auth::user();

        $sppdQuery = Sppd::where('id', $id)->where('jenis', Sppd::JENIS_SPPD);

        if ($user->role !== 'superadmin') {
            $sppdQuery->where('kode_lembaga', $user->kode_lembaga);
        }

        $sppd = $sppdQuery->firstOrFail();

        Gate::authorize('print', $sppd);

        $kodeLembaga = $sppd->kode_lembaga;

        $sppd->load(['pegawais' => function ($query) use ($kodeLembaga) {
            $query->where('pegawais.kode_lembaga', $kodeLembaga)
                ->with(['jabatan', 'pangkat', 'golongan']);
        }]);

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
