<?php

namespace Tests\Concerns;

use App\Models\DasarHukum;
use App\Models\Golongan;
use App\Models\Jabatan;
use App\Models\KopKhusus;
use App\Models\Lembaga;
use App\Models\Pangkat;
use App\Models\Pegawai;
use App\Models\Sppd;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

trait CreatesTenantFixtures
{
    protected function createLembaga(string $kode, ?string $nama = null): Lembaga
    {
        $nama ??= 'Lembaga ' . $kode;

        return Lembaga::withoutGlobalScopes()->create([
            'kode_lembaga' => $kode,
            'kode_lembaga_surat' => $kode,
            'nama_lembaga' => $nama,
            'alamat_lembaga' => 'Alamat ' . $nama,
            'email_lembaga' => strtolower($kode) . '@example.test',
        ]);
    }

    protected function createUser(
        string $role = 'admin_lembaga',
        ?string $kodeLembaga = null,
        ?string $email = null,
        string $password = 'Password123!'
    ): User {
        $email ??= strtolower($role) . '-' . Str::lower(Str::random(8)) . '@example.test';

        return User::create([
            'name' => 'Pengguna ' . $role,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => $role,
            'kode_lembaga' => $kodeLembaga,
        ]);
    }

    protected function createPegawai(string $kodeLembaga, string $nama = 'Pegawai Uji', array $overrides = []): Pegawai
    {
        $jabatan = Jabatan::firstOrCreate(['nama_jabatan' => 'Kepala Sekolah']);
        $pangkat = Pangkat::firstOrCreate(['nama_pangkat' => 'Pembina']);
        $golongan = Golongan::firstOrCreate(['nama_golongan' => 'IV/a']);

        return Pegawai::withoutGlobalScopes()->create(array_merge([
            'kode_lembaga' => $kodeLembaga,
            'nama_pegawai' => $nama,
            'nip' => '198001012005011001',
            'jabatan_id' => $jabatan->id,
            'jabatan_kepegawaian' => 'Kepala Sekolah',
            'pangkat_id' => $pangkat->id,
            'golongan_id' => $golongan->id,
        ], $overrides));
    }

    protected function createKopKhusus(string $kodeLembaga, string $nama = 'Kop Khusus Uji', array $overrides = []): KopKhusus
    {
        return KopKhusus::withoutGlobalScopes()->create(array_merge([
            'kode_lembaga' => $kodeLembaga,
            'nama_lembaga' => $nama,
            'alamat_lembaga' => 'Alamat ' . $nama,
            'logo' => null,
        ], $overrides));
    }

    protected function createSppd(
        string $kodeLembaga,
        Pegawai $pegawai,
        string $jenis = Sppd::JENIS_SPPD,
        string $nomorUrut = '001',
        array $overrides = []
    ): Sppd {
        $defaults = [
            'nomor_surat' => '800/' . $nomorUrut . '/' . $kodeLembaga . '/2026',
            'kode_klasifikasi' => '800',
            'nomor_surat_urut' => $nomorUrut,
            'kode_lembaga_surat' => $kodeLembaga,
            'tahun_surat' => '2026',
            'tahun_anggaran' => 2026,
            'tanggal_surat' => '2026-01-10',
            'tempat_terbit' => 'Kota Uji',
            'pejabat_penerbit' => 'Kepala Sekolah',
            'pegawai_id' => $pegawai->id,
            'maksud_tujuan' => 'Melaksanakan tugas dinas',
            'dasar_surat' => 'Peraturan Daerah',
            'instansi_tujuan' => 'Instansi Tujuan',
            'kode_rekening' => '5.1.02.01',
            'keterangan' => 'Uji coba',
            'asal_keberangkatan' => 'Kota Asal',
            'tempat_tujuan' => 'Kota Tujuan',
            'jenis_kendaraan' => 'Mobil',
            'lama_hari' => 2,
            'tanggal_berangkat' => '2026-01-11',
            'tanggal_kembali' => '2026-01-12',
            'hari_pelaksanaan' => 'Senin',
            'waktu_pelaksanaan' => '08.00',
        ];

        $sppd = new Sppd(array_merge($defaults, $overrides));
        $sppd->kode_lembaga = $kodeLembaga;
        $sppd->jenis = $jenis;
        $sppd->status = $overrides['status'] ?? Sppd::STATUS_BARU;
        $sppd->save();

        $sppd->pegawais()->sync([$pegawai->id]);

        return $sppd;
    }

    protected function createDasarHukum(string $kodeLembaga, int $tahun, array $items = ['Peraturan Daerah Nomor 1 Tahun 2026']): DasarHukum
    {
        return DasarHukum::withoutGlobalScopes()->create([
            'kode_lembaga' => $kodeLembaga,
            'tahun_anggaran' => $tahun,
            'dasar_hukum' => $items,
        ]);
    }

    protected function validPegawaiPayload(array $overrides = []): array
    {
        $jabatan = Jabatan::firstOrCreate(['nama_jabatan' => 'Kepala Sekolah']);
        $pangkat = Pangkat::firstOrCreate(['nama_pangkat' => 'Pembina']);
        $golongan = Golongan::firstOrCreate(['nama_golongan' => 'IV/a']);

        return array_merge([
            'nama_pegawai' => 'Pegawai Baru',
            'nip' => '199001012020011001',
            'jabatan_id' => $jabatan->id,
            'jabatan_kepegawaian' => 'Kepala Sekolah',
            'pangkat_id' => $pangkat->id,
            'golongan_id' => $golongan->id,
        ], $overrides);
    }

    protected function validSppdPayload(Pegawai $pegawai, string $nomorUrut = '777', array $overrides = []): array
    {
        return array_merge([
            'kode_klasifikasi' => '800',
            'nomor_surat_urut' => $nomorUrut,
            'kode_lembaga_surat' => $pegawai->kode_lembaga,
            'tahun_surat' => '2026',
            'tahun_anggaran' => 2026,
            'tanggal_surat' => '2026-02-01',
            'tempat_terbit' => 'Kota Uji',
            'pejabat_penerbit' => 'Kepala Sekolah',
            'pegawai_ids' => [$pegawai->id],
            'dasar_surat' => 'Peraturan Daerah',
            'maksud_tujuan' => 'Tugas dinas',
            'asal_keberangkatan' => 'Kota Asal',
            'tempat_tujuan' => 'Kota Tujuan',
            'hari_pelaksanaan' => 'Senin',
            'waktu_pelaksanaan' => '08.00',
            'tanggal_berangkat' => '2026-02-02',
            'tanggal_kembali' => '2026-02-03',
            'jenis_kendaraan' => 'Mobil',
            'kode_rekening' => '5.1.02.01',
            'instansi_tujuan' => 'Instansi Tujuan',
            'keterangan' => 'Uji coba',
        ], $overrides);
    }

    protected function validStkPayload(Pegawai $pegawai, KopKhusus $kopKhusus, string $nomorUrut = '888', array $overrides = []): array
    {
        return array_merge($this->validSppdPayload($pegawai, $nomorUrut), [
            'kop_khusus_id' => $kopKhusus->id,
        ], $overrides);
    }
}
