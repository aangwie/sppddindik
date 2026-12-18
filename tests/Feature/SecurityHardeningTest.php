<?php

namespace Tests\Feature;

use App\Models\AppSetting;
use App\Models\SmtpSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Tests\Concerns\CreatesTenantFixtures;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use CreatesTenantFixtures, RefreshDatabase;

    public function test_root_redirects_to_login_and_login_page_has_security_headers_and_nonce(): void
    {
        $this->get('/')->assertRedirect('/login');

        $response = $this->get('/login')->assertOk();
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

        $csp = (string) $response->baseResponse->headers->get('Content-Security-Policy');

        $this->assertStringContainsString("default-src 'self'", $csp);
        $this->assertStringContainsString("object-src 'none'", $csp);
        $this->assertStringContainsString("frame-ancestors 'self'", $csp);
        $this->assertMatchesRegularExpression("/'nonce-([^']+)'/", $csp);

        preg_match("/'nonce-([^']+)'/", $csp, $matches);
        $this->assertNotEmpty($matches[1] ?? null);
        $response->assertSee('nonce="' . $matches[1] . '"', false);

        $this->assertFileExists(public_path('js/app.js'));
    }

    public function test_public_registration_is_disabled_by_default(): void
    {
        config(['app.allow_public_registration' => false]);

        $this->get('/register')->assertForbidden();
        $this->post('/register', [])->assertForbidden();
        $this->assertDatabaseMissing('lembagas', ['kode_lembaga' => 'LMB-REG-001']);
    }

    public function test_public_registration_validates_policy_and_tombstone_when_enabled(): void
    {
        config(['app.allow_public_registration' => true]);

        $payload = [
            'kode_lembaga' => 'LMB-REG-001',
            'nama_lembaga' => 'Lembaga Registrasi',
            'alamat_lembaga' => 'Jl. Pendidikan No. 1',
            'name' => 'Admin Registrasi',
            'email' => 'registrasi@example.test',
            'password' => 'password',
            'password_confirmation' => 'password',
        ];

        $this->post('/register', $payload)->assertSessionHasErrors('password');
        $this->assertDatabaseMissing('lembagas', ['kode_lembaga' => 'LMB-REG-001']);

        $payload['password'] = 'StrongPass123';
        $payload['password_confirmation'] = 'StrongPass123';

        $this->post('/register', $payload)->assertRedirect(route('login'));

        $user = User::where('email', 'registrasi@example.test')->firstOrFail();
        $this->assertSame('admin_lembaga', $user->role);
        $this->assertSame('LMB-REG-001', $user->kode_lembaga);
        $this->assertTrue(Hash::check('StrongPass123', $user->password));
        $this->assertDatabaseHas('lembagas', ['kode_lembaga' => 'LMB-REG-001']);

        DB::table('lembaga_tombstones')->insert([
            'kode_lembaga' => 'LMB-TOMBSTONE',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $tombstonePayload = array_merge($payload, [
            'kode_lembaga' => 'LMB-TOMBSTONE',
            'email' => 'tombstone@example.test',
        ]);

        $this->post('/register', $tombstonePayload)->assertSessionHasErrors('kode_lembaga');
        $this->assertDatabaseMissing('users', ['email' => 'tombstone@example.test']);
    }

    public function test_login_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'login' => 'tidak-ada@example.test',
                'password' => 'SalahPassword123',
            ])->assertStatus(302);
        }

        $this->post('/login', [
            'login' => 'tidak-ada@example.test',
            'password' => 'SalahPassword123',
        ])->assertStatus(429);
    }

    public function test_password_reset_uses_hashed_token_expiry_and_invalidates_sessions(): void
    {
        Mail::fake();

        $user = $this->createUser('superadmin', null, 'reset@example.test');

        $response = $this->post('/forgot-password', ['email' => $user->email]);
        $response->assertRedirect();
        $response->assertSessionHas('success');

        $row = DB::table('password_reset_tokens')->where('email', $user->email)->first();
        $this->assertNotNull($row);
        $this->assertStringStartsWith('$2y$', $row->token);
        $this->assertNotNull($row->expires_at);
        $this->assertTrue(now()->addMinutes(60)->greaterThanOrEqualTo(\Carbon\Carbon::parse($row->expires_at)));

        $unknownResponse = $this->post('/forgot-password', ['email' => 'tidak-terdaftar@example.test']);
        $unknownResponse->assertRedirect();
        $unknownResponse->assertSessionHas('success');

        $rawToken = Str::random(64);
        DB::table('password_reset_tokens')->where('email', $user->email)->update([
            'token' => Hash::make($rawToken),
            'created_at' => now(),
            'expires_at' => now()->addMinutes(60),
        ]);

        DB::table('users')->where('id', $user->id)->update(['remember_token' => 'remember-lama']);
        DB::table('sessions')->insert([
            'id' => 'session-lama-1',
            'user_id' => $user->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'test',
            'payload' => 'payload',
            'last_activity' => time(),
        ]);

        $newPassword = 'NewStrongPass123';
        $this->post('/reset-password', [
            'email' => $user->email,
            'token' => $rawToken,
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
        ])->assertRedirect(route('login'));

        $freshUser = User::findOrFail($user->id);
        $this->assertTrue(Hash::check($newPassword, $freshUser->password));
        $this->assertNotSame('remember-lama', $freshUser->remember_token);
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
        $this->assertDatabaseMissing('sessions', ['id' => 'session-lama-1']);
    }

    public function test_password_reset_rejects_expired_token_and_weak_password(): void
    {
        $user = $this->createUser('admin_lembaga', 'LMB-001', 'expired@example.test');
        $rawToken = Str::random(64);

        DB::table('password_reset_tokens')->insert([
            'email' => $user->email,
            'token' => Hash::make($rawToken),
            'created_at' => now()->subHours(2),
            'expires_at' => now()->subMinute(),
        ]);

        $this->post('/reset-password', [
            'email' => $user->email,
            'token' => $rawToken,
            'password' => 'NewStrongPass123',
            'password_confirmation' => 'NewStrongPass123',
        ])->assertSessionHas('error');

        $this->assertTrue(Hash::check('Password123!', User::findOrFail($user->id)->password));

        DB::table('password_reset_tokens')->insert([
            'email' => $user->email,
            'token' => Hash::make($rawToken),
            'created_at' => now(),
            'expires_at' => now()->addMinutes(60),
        ]);

        $this->post('/reset-password', [
            'email' => $user->email,
            'token' => $rawToken,
            'password' => 'lemah',
            'password_confirmation' => 'lemah',
        ])->assertSessionHasErrors('password');
    }

    public function test_smtp_password_is_encrypted_hidden_and_not_overwritten_when_blank(): void
    {
        $superadmin = $this->createUser('superadmin');

        $smtp = SmtpSetting::create([
            'mail_driver' => 'smtp',
            'mail_host' => 'smtp.example.test',
            'mail_port' => '587',
            'mail_username' => 'smtp-user',
            'mail_password' => 'smtp-secret-lama',
            'mail_encryption' => 'tls',
            'mail_from_address' => 'no-reply@example.test',
            'mail_from_name' => 'SPPD Test',
        ]);

        $raw = DB::table('smtp_settings')->where('id', $smtp->id)->value('mail_password');
        $this->assertNotSame('smtp-secret-lama', $raw);
        $this->assertSame('smtp-secret-lama', Crypt::decryptString($raw));
        $this->assertSame('smtp-secret-lama', $smtp->fresh()->mail_password);
        $this->assertArrayNotHasKey('mail_password', $smtp->fresh()->toArray());

        $page = $this->actingAs($superadmin)->get('/pengaturan-email')->assertOk();
        $page->assertDontSee('smtp-secret-lama');
        $page->assertSee('Kosongkan jika tidak ingin mengubah password');

        $payload = [
            'mail_host' => 'smtp.example.test',
            'mail_port' => 587,
            'mail_username' => 'smtp-user',
            'mail_password' => '',
            'mail_encryption' => 'tls',
            'mail_from_address' => 'no-reply@example.test',
            'mail_from_name' => 'SPPD Test',
        ];

        $this->put('/pengaturan-email', $payload)->assertRedirect();
        $this->assertSame('smtp-secret-lama', $smtp->fresh()->mail_password);

        $payload['mail_password'] = 'smtp-secret-baru';
        $this->put('/pengaturan-email', $payload)->assertRedirect();

        $rawBaru = DB::table('smtp_settings')->where('id', $smtp->id)->value('mail_password');
        $this->assertNotSame('smtp-secret-baru', $rawBaru);
        $this->assertSame('smtp-secret-baru', $smtp->fresh()->mail_password);
    }

    public function test_app_setting_secrets_are_encrypted_with_legacy_plaintext_fallback(): void
    {
        AppSetting::setSecret('github_token', 'ghp_rahasia');

        $raw = DB::table('app_settings')->where('key', 'github_token')->value('value');
        $this->assertNotSame('ghp_rahasia', $raw);
        $this->assertSame('ghp_rahasia', Crypt::decryptString($raw));
        $this->assertSame('ghp_rahasia', AppSetting::getSecret('github_token'));

        DB::table('app_settings')->insert([
            'key' => 'legacy_secret',
            'value' => 'plaintext-lama',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->assertSame('plaintext-lama', AppSetting::getSecret('legacy_secret'));
    }

    public function test_update_endpoint_is_locked_and_unsafe_update_routes_are_removed(): void
    {
        $this->assertTrue(Route::has('app.update.maintenance'));
        $this->assertFalse(Route::has('app.update.process'));
        $this->assertFalse(Route::has('app.update.saveToken'));

        $superadmin = $this->createUser('superadmin');
        $admin = $this->createUser('admin_lembaga', 'LMB-001');

        $this->actingAs($superadmin)
            ->get('/update-aplikasi')
            ->assertOk()
            ->assertSee('Pembaruan Aplikasi')
            ->assertDontSee('git pull')
            ->assertDontSee('shell_exec');

        $this->actingAs($admin)
            ->get('/update-aplikasi')
            ->assertForbidden();

        $this->actingAs($admin)
            ->post('/update-aplikasi/maintenance', [
                'action' => 'clear-config',
                'current_password' => 'Password123!',
            ])
            ->assertForbidden();

        $this->actingAs($superadmin)
            ->post('/update-aplikasi/maintenance', [
                'action' => 'git-pull',
                'current_password' => 'Password123!',
            ])
            ->assertSessionHasErrors('action');

        $this->actingAs($superadmin)
            ->post('/update-aplikasi/maintenance', [
                'action' => 'clear-config',
                'current_password' => 'PasswordSalah123',
            ])
            ->assertSessionHasErrors('current_password');

        $this->actingAs($superadmin)
            ->post('/update-aplikasi/maintenance', [
                'action' => 'clear-config',
                'current_password' => 'Password123!',
            ])
            ->assertRedirect(route('app.update.index'))
            ->assertSessionHas('update_status', 'success')
            ->assertSessionHas('logs');
    }

    public function test_stored_xss_in_lembaga_name_is_escaped_in_destroy_confirmation(): void
    {
        $superadmin = $this->createUser('superadmin');
        $payload = '"><script>alert(1)</script>';
        $this->createLembaga('LMB-XSS', $payload);

        $response = $this->actingAs($superadmin)->get('/lembaga')->assertOk();

        $response->assertDontSee('<script>alert(1)</script>', false);
        $response->assertDontSee('onsubmit=', false);
        $response->assertSee('data-confirm=', false);
        $response->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }
}
