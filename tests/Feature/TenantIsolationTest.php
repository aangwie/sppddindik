<?php

namespace Tests\Feature;

use App\Models\KopKhusus;
use App\Models\Lembaga;
use App\Models\Pegawai;
use App\Models\Sppd;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Concerns\CreatesTenantFixtures;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use CreatesTenantFixtures, RefreshDatabase;

    private Lembaga $lembaga1;
    private Lembaga $lembaga2;
    private User $admin1;
    private User $admin2;
    private User $superadmin;
    private Pegawai $pegawai1;
    private Pegawai $pegawai2;
    private Sppd $sppd1;
    private Sppd $sppd2;
    private KopKhusus $kop1;
    private KopKhusus $kop2;

    protected function setUp(): void
    {
        parent::setUp();

        $this->lembaga1 = $this->createLembaga('LMB-001', 'Lembaga Satu');
        $this->lembaga2 = $this->createLembaga('LMB-002', 'Lembaga Dua');
        $this->admin1 = $this->createUser('admin_lembaga', 'LMB-001', 'admin1@example.test');
        $this->admin2 = $this->createUser('admin_lembaga', 'LMB-002', 'admin2@example.test');
        $this->superadmin = $this->createUser('superadmin', null, 'superadmin@example.test');
        $this->pegawai1 = $this->createPegawai('LMB-001', 'Pegawai Satu');
        $this->pegawai2 = $this->createPegawai('LMB-002', 'Pegawai Dua');
        $this->sppd1 = $this->createSppd('LMB-001', $this->pegawai1);
        $this->sppd2 = $this->createSppd('LMB-002', $this->pegawai2);
        $this->kop1 = $this->createKopKhusus('LMB-001', 'Kop Satu');
        $this->kop2 = $this->createKopKhusus('LMB-002', 'Kop Dua');
    }

    public function test_admin_cannot_access_or_modify_other_tenant_pegawai(): void
    {
        $this->actingAs($this->admin1)
            ->get('/pegawai')
            ->assertOk()
            ->assertSee('Pegawai Satu')
            ->assertDontSee('Pegawai Dua');

        $this->actingAs($this->admin1)
            ->get('/pegawai/' . $this->pegawai2->id . '/edit')
            ->assertNotFound();

        $this->actingAs($this->admin1)
            ->put('/pegawai/' . $this->pegawai2->id, $this->validPegawaiPayload())
            ->assertNotFound();

        $this->actingAs($this->admin1)
            ->delete('/pegawai/' . $this->pegawai2->id)
            ->assertNotFound();

        $this->assertDatabaseHas('pegawais', [
            'id' => $this->pegawai2->id,
            'nama_pegawai' => 'Pegawai Dua',
        ]);

        $this->actingAs($this->admin1)
            ->post('/pegawai', $this->validPegawaiPayload([
                'nama_pegawai' => 'Pegawai Baru Satu',
                'kode_lembaga' => 'LMB-002',
            ]))
            ->assertRedirect(route('pegawai.index'));

        $baru = Pegawai::withoutGlobalScopes()
            ->where('nama_pegawai', 'Pegawai Baru Satu')
            ->firstOrFail();
        $this->assertSame('LMB-001', $baru->kode_lembaga);
    }

    public function test_superadmin_cannot_use_tenant_only_pegawai_menu(): void
    {
        $this->actingAs($this->superadmin)->get('/pegawai')->assertForbidden();
        $this->actingAs($this->superadmin)->post('/pegawai', $this->validPegawaiPayload())->assertForbidden();
    }

    public function test_admin_cannot_access_or_modify_other_tenant_sppd(): void
    {
        $this->actingAs($this->admin1)
            ->get('/sppd')
            ->assertOk()
            ->assertSee($this->sppd1->nomor_surat)
            ->assertDontSee($this->sppd2->nomor_surat);

        $this->actingAs($this->admin1)
            ->get('/sppd/' . $this->sppd2->id . '/edit')
            ->assertNotFound();

        $this->actingAs($this->admin1)
            ->put('/sppd/' . $this->sppd2->id, $this->validSppdPayload($this->pegawai1, '777'))
            ->assertNotFound();

        $this->actingAs($this->admin1)
            ->delete('/sppd/' . $this->sppd2->id)
            ->assertNotFound();

        $this->actingAs($this->admin1)
            ->get('/sppd/' . $this->sppd2->id . '/print')
            ->assertNotFound();

        $this->assertDatabaseHas('sppds', ['id' => $this->sppd2->id]);
    }

    public function test_sppd_rejects_cross_tenant_pegawai_and_prevents_mass_assignment(): void
    {
        $this->actingAs($this->admin1)
            ->post('/sppd', $this->validSppdPayload($this->pegawai2, '776'))
            ->assertSessionHasErrors('pegawai_ids.0');

        $this->assertDatabaseMissing('sppds', [
            'nomor_surat' => '800/776/LMB-002/2026',
        ]);

        $this->actingAs($this->admin1)
            ->post('/sppd', $this->validSppdPayload($this->pegawai1, '777', [
                'kode_lembaga' => 'LMB-002',
                'jenis' => 'khusus',
                'status' => 'Disetujui',
            ]))
            ->assertRedirect(route('sppd.index'));

        $created = Sppd::withoutGlobalScopes()
            ->where('nomor_surat', '800/777/LMB-001/2026')
            ->firstOrFail();

        $this->assertSame('LMB-001', $created->kode_lembaga);
        $this->assertSame(Sppd::JENIS_SPPD, $created->jenis);
        $this->assertSame(Sppd::STATUS_BARU, $created->status);
        $this->assertSame(
            [$this->pegawai1->id],
            DB::table('sppd_pegawai')->where('sppd_id', $created->id)->pluck('pegawai_id')->map(fn ($v) => (int) $v)->all()
        );
    }

    public function test_admin_can_update_own_sppd_without_changing_tenant_or_type(): void
    {
        $this->actingAs($this->admin1)
            ->put('/sppd/' . $this->sppd1->id, $this->validSppdPayload($this->pegawai1, '001', [
                'kode_lembaga' => 'LMB-002',
                'jenis' => 'khusus',
                'status' => 'Disetujui',
                'maksud_tujuan' => 'Tujuan diperbarui',
            ]))
            ->assertRedirect(route('sppd.index'));

        $fresh = Sppd::withoutGlobalScopes()->findOrFail($this->sppd1->id);
        $this->assertSame('LMB-001', $fresh->kode_lembaga);
        $this->assertSame(Sppd::JENIS_SPPD, $fresh->jenis);
        $this->assertSame(Sppd::STATUS_BARU, $fresh->status);
        $this->assertSame('Tujuan diperbarui', $fresh->maksud_tujuan);
    }

    public function test_surat_tugas_khusus_is_isolated_and_tenant_relations_are_validated(): void
    {
        $stk1 = $this->createSppd('LMB-001', $this->pegawai1, Sppd::JENIS_KHUSUS, '201', [
            'kop_khusus_id' => $this->kop1->id,
        ]);
        $stk2 = $this->createSppd('LMB-002', $this->pegawai2, Sppd::JENIS_KHUSUS, '201', [
            'kop_khusus_id' => $this->kop2->id,
        ]);

        $this->actingAs($this->admin1)
            ->get('/surat-tugas-khusus')
            ->assertOk()
            ->assertSee($stk1->nomor_surat)
            ->assertDontSee($stk2->nomor_surat);

        $this->actingAs($this->admin1)
            ->get('/surat-tugas-khusus/' . $stk2->id . '/edit')
            ->assertNotFound();

        $this->actingAs($this->admin1)
            ->put('/surat-tugas-khusus/' . $stk2->id, $this->validStkPayload($this->pegawai1, $this->kop1, '202'))
            ->assertNotFound();

        $this->actingAs($this->admin1)
            ->delete('/surat-tugas-khusus/' . $stk2->id)
            ->assertNotFound();

        $this->actingAs($this->admin1)
            ->post('/surat-tugas-khusus', $this->validStkPayload($this->pegawai1, $this->kop2, '889'))
            ->assertSessionHasErrors('kop_khusus_id');

        $this->actingAs($this->admin1)
            ->post('/surat-tugas-khusus', $this->validStkPayload($this->pegawai2, $this->kop1, '890'))
            ->assertSessionHasErrors('pegawai_ids.0');

        $this->actingAs($this->admin1)
            ->post('/surat-tugas-khusus', $this->validStkPayload($this->pegawai1, $this->kop1, '888', [
                'kode_lembaga' => 'LMB-002',
                'jenis' => 'sppd',
                'status' => 'Disetujui',
            ]))
            ->assertRedirect(route('surat_tugas_khusus.index'));

        $created = Sppd::withoutGlobalScopes()
            ->where('nomor_surat', '800/888/LMB-001/2026')
            ->firstOrFail();

        $this->assertSame('LMB-001', $created->kode_lembaga);
        $this->assertSame(Sppd::JENIS_KHUSUS, $created->jenis);
        $this->assertSame(Sppd::STATUS_BARU, $created->status);
        $this->assertSame($this->kop1->id, $created->kop_khusus_id);
    }

    public function test_kop_khusus_is_isolated_and_cannot_be_modified_across_tenants(): void
    {
        $this->actingAs($this->admin1)
            ->get('/kop-khusus')
            ->assertOk()
            ->assertSee('Kop Satu')
            ->assertDontSee('Kop Dua');

        $this->actingAs($this->admin1)
            ->get('/kop-khusus/' . $this->kop2->id . '/edit')
            ->assertNotFound();

        $this->actingAs($this->admin1)
            ->put('/kop-khusus/' . $this->kop2->id, [
                'nama_lembaga' => 'Diubah',
                'alamat_lembaga' => 'Alamat diubah',
            ])
            ->assertNotFound();

        $this->actingAs($this->admin1)
            ->delete('/kop-khusus/' . $this->kop2->id)
            ->assertNotFound();

        $this->assertDatabaseHas('kop_khusus', ['id' => $this->kop2->id, 'nama_lembaga' => 'Kop Dua']);

        $this->actingAs($this->admin1)
            ->post('/kop-khusus', [
                'kode_lembaga' => 'LMB-002',
                'nama_lembaga' => 'Kop Baru',
                'alamat_lembaga' => 'Alamat kop baru',
            ])
            ->assertRedirect(route('kop_khusus.index'));

        $this->assertDatabaseHas('kop_khusus', [
            'nama_lembaga' => 'Kop Baru',
            'kode_lembaga' => 'LMB-001',
        ]);
    }

    public function test_admin_lembaga_is_blocked_from_superadmin_menus_and_cross_tenant_dasar_hukum(): void
    {
        $this->actingAs($this->admin1)->get('/lembaga')->assertForbidden();
        $this->actingAs($this->admin1)->get('/master')->assertForbidden();
        $this->actingAs($this->admin1)->get('/pengaturan-email')->assertForbidden();
        $this->actingAs($this->admin1)->get('/update-aplikasi')->assertForbidden();

        $this->actingAs($this->admin1)
            ->post('/dasar-hukum/get-lembaga', ['kode_lembaga' => 'LMB-002'])
            ->assertForbidden();

        $this->actingAs($this->admin1)
            ->post('/dasar-hukum/get-lembaga', ['kode_lembaga' => 'LMB-001'])
            ->assertRedirect();

        $this->actingAs($this->admin1)
            ->put('/dasar-hukum', [
                'kode_lembaga' => 'LMB-002',
                'tahun_anggaran' => 2026,
                'dasar_hukum' => ['Peraturan Lembaga Lain'],
            ])
            ->assertForbidden();

        $this->actingAs($this->admin1)
            ->put('/dasar-hukum', [
                'kode_lembaga' => 'LMB-001',
                'tahun_anggaran' => 2026,
                'dasar_hukum' => ['Peraturan Lembaga Satu'],
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('dasar_hukums', [
            'kode_lembaga' => 'LMB-001',
            'tahun_anggaran' => 2026,
        ]);
        $this->assertDatabaseMissing('dasar_hukums', [
            'kode_lembaga' => 'LMB-002',
            'tahun_anggaran' => 2026,
        ]);
    }

    public function test_deleting_lembaga_cascades_tenant_data_and_creates_tombstone(): void
    {
        $admin2 = $this->admin2;
        $pegawai2 = $this->pegawai2;
        $sppd2 = $this->sppd2;
        $kop2 = $this->kop2;

        DB::table('sessions')->insert([
            'id' => 'session-admin2',
            'user_id' => $admin2->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'test',
            'payload' => 'payload',
            'last_activity' => time(),
        ]);

        $this->actingAs($this->superadmin)
            ->delete('/lembaga/' . $this->lembaga2->id)
            ->assertRedirect(route('lembaga.index'));

        $this->assertDatabaseMissing('lembagas', ['id' => $this->lembaga2->id]);
        $this->assertDatabaseMissing('users', ['id' => $admin2->id]);
        $this->assertDatabaseMissing('pegawais', ['id' => $pegawai2->id]);
        $this->assertDatabaseMissing('sppds', ['id' => $sppd2->id]);
        $this->assertDatabaseMissing('kop_khusus', ['id' => $kop2->id]);
        $this->assertDatabaseMissing('sessions', ['id' => 'session-admin2']);
        $this->assertDatabaseHas('lembaga_tombstones', ['kode_lembaga' => 'LMB-002']);

        auth()->logout();
        $this->flushSession();
        config(['app.allow_public_registration' => true]);
        $this->post('/register', [
            'kode_lembaga' => 'LMB-002',
            'nama_lembaga' => 'Coba Daftar Ulang',
            'alamat_lembaga' => 'Alamat baru',
            'name' => 'Admin Baru',
            'email' => 'daftarulang@example.test',
            'password' => 'StrongPass123',
            'password_confirmation' => 'StrongPass123',
        ])->assertSessionHasErrors('kode_lembaga');
    }
}
