<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LembagaController;
use App\Http\Middleware\IsSuperadmin;
use App\Http\Controllers\LembagaProfileController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\PemdaController;
use App\Http\Controllers\KodeSuratController;
use App\Http\Controllers\SppdController;
use App\Http\Controllers\SmtpController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AppUpdateController;
use App\Http\Controllers\SuperadminProfileController;
use App\Http\Controllers\DasarHukumController;
use App\Http\Controllers\SuratTugasKhususController;
use App\Http\Controllers\KopKhususController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Group GUEST
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('reset-password', [ForgotPasswordController::class, 'reset'])->name('password.update');
});

// Group AUTH
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // MENU PENGATURAN LEMBAGA
    Route::get('/pengaturan-lembaga', [LembagaProfileController::class, 'index'])->name('lembaga.profile');
    Route::put('/pengaturan-lembaga', [LembagaProfileController::class, 'update'])->name('lembaga.profile.update');

    // MENU KODE SURAT
    Route::get('/kode-surat', [KodeSuratController::class, 'index'])->name('kode_surat.index');
    Route::put('/kode-surat', [KodeSuratController::class, 'update'])->name('kode_surat.update');

    // MENU SPPD
    Route::resource('sppd', SppdController::class);
    Route::get('/sppd/{id}/print', [SppdController::class, 'print'])->name('sppd.print');

    // MENU SURAT TUGAS KHUSUS (sisi non admin / admin lembaga)
    Route::get('/surat-tugas-khusus', [SuratTugasKhususController::class, 'index'])->name('surat_tugas_khusus.index');
    Route::get('/surat-tugas-khusus/create', [SuratTugasKhususController::class, 'create'])->name('surat_tugas_khusus.create');
    Route::post('/surat-tugas-khusus', [SuratTugasKhususController::class, 'store'])->name('surat_tugas_khusus.store');
    Route::get('/surat-tugas-khusus/{id}/edit', [SuratTugasKhususController::class, 'edit'])->name('surat_tugas_khusus.edit');
    Route::put('/surat-tugas-khusus/{id}', [SuratTugasKhususController::class, 'update'])->name('surat_tugas_khusus.update');
    Route::delete('/surat-tugas-khusus/{id}', [SuratTugasKhususController::class, 'destroy'])->name('surat_tugas_khusus.destroy');
    Route::get('/surat-tugas-khusus/{id}/print', [SuratTugasKhususController::class, 'print'])->name('surat_tugas_khusus.print');

    // MENU KOP KHUSUS (sisi non admin / admin lembaga)
    Route::get('/kop-khusus', [KopKhususController::class, 'index'])->name('kop_khusus.index');
    Route::get('/kop-khusus/create', [KopKhususController::class, 'create'])->name('kop_khusus.create');
    Route::post('/kop-khusus', [KopKhususController::class, 'store'])->name('kop_khusus.store');
    Route::get('/kop-khusus/{id}/edit', [KopKhususController::class, 'edit'])->name('kop_khusus.edit');
    Route::put('/kop-khusus/{id}', [KopKhususController::class, 'update'])->name('kop_khusus.update');
    Route::delete('/kop-khusus/{id}', [KopKhususController::class, 'destroy'])->name('kop_khusus.destroy');

    Route::resource('pegawai', PegawaiController::class);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // MENU DASAR HUKUM (Accessible by both admin_lembaga and superadmin)
    Route::get('/dasar-hukum', [DasarHukumController::class, 'index'])->name('dasar_hukum.index');
    Route::put('/dasar-hukum', [DasarHukumController::class, 'update'])->name('dasar_hukum.update');
    Route::post('/dasar-hukum/get-lembaga', [DasarHukumController::class, 'getLembaga'])->name('dasar_hukum.get_lembaga');

    // GROUP SUPERADMIN
    Route::middleware(IsSuperadmin::class)->group(function () {
        Route::get('/lembaga', [LembagaController::class, 'index'])->name('lembaga.index');
        Route::get('/lembaga/{id}/edit', [LembagaController::class, 'edit'])->name('lembaga.edit');
        Route::put('/lembaga/{id}', [LembagaController::class, 'update'])->name('lembaga.update');
        Route::delete('/lembaga/{id}', [LembagaController::class, 'destroy'])->name('lembaga.destroy');
        Route::post('/lembaga/{id}/reset-password', [LembagaController::class, 'resetPassword'])->name('lembaga.resetPassword');

        // ROUTE PROFIL PEMDA
        Route::get('/profil-pemda', [PemdaController::class, 'index'])->name('pemda.index');
        Route::put('/profil-pemda', [PemdaController::class, 'update'])->name('pemda.update');

        // Pengaturan SMTP
        Route::get('/pengaturan-email', [SmtpController::class, 'index'])->name('smtp.index');
        Route::put('/pengaturan-email', [SmtpController::class, 'update'])->name('smtp.update');

        // MENU UPDATE APLIKASI
        Route::get('/update-aplikasi', [AppUpdateController::class, 'index'])->name('app.update.index');
        Route::post('/update-aplikasi', [AppUpdateController::class, 'update'])->name('app.update.process');
        Route::post('/update-aplikasi/save-token', [AppUpdateController::class, 'saveToken'])->name('app.update.saveToken');
        Route::post('/update-aplikasi/clear-config', [AppUpdateController::class, 'clearConfig'])->name('app.update.clearConfig');
        Route::post('/update-aplikasi/clear-cache', [AppUpdateController::class, 'clearCache'])->name('app.update.clearCache');
        Route::post('/update-aplikasi/run-migration', [AppUpdateController::class, 'runMigration'])->name('app.update.runMigration');
        Route::post('/update-aplikasi/symlink-storage', [AppUpdateController::class, 'symlinkStorage'])->name('app.update.symlinkStorage');

        // PROFIL SUPERADMIN (Ganti Password)
        Route::get('/superadmin/profile', [SuperadminProfileController::class, 'edit'])->name('superadmin.profile');
        Route::put('/superadmin/profile', [SuperadminProfileController::class, 'update'])->name('superadmin.profile.update');

        Route::prefix('master')->name('master.')->group(function () {
            Route::get('/', [MasterDataController::class, 'index'])->name('index');

            Route::post('/jabatan', [MasterDataController::class, 'storeJabatan'])->name('jabatan.store');
            Route::get('/jabatan/{id}/edit', [MasterDataController::class, 'editJabatan'])->name('jabatan.edit');
            Route::put('/jabatan/{id}', [MasterDataController::class, 'updateJabatan'])->name('jabatan.update');
            Route::delete('/jabatan/{id}', [MasterDataController::class, 'destroyJabatan'])->name('jabatan.destroy');

            Route::post('/pangkat', [MasterDataController::class, 'storePangkat'])->name('pangkat.store');
            Route::get('/pangkat/{id}/edit', [MasterDataController::class, 'editPangkat'])->name('pangkat.edit');
            Route::put('/pangkat/{id}', [MasterDataController::class, 'updatePangkat'])->name('pangkat.update');
            Route::delete('/pangkat/{id}', [MasterDataController::class, 'destroyPangkat'])->name('pangkat.destroy');

            Route::post('/golongan', [MasterDataController::class, 'storeGolongan'])->name('golongan.store');
            Route::get('/golongan/{id}/edit', [MasterDataController::class, 'editGolongan'])->name('golongan.edit');
            Route::put('/golongan/{id}', [MasterDataController::class, 'updateGolongan'])->name('golongan.update');
            Route::delete('/golongan/{id}', [MasterDataController::class, 'destroyGolongan'])->name('golongan.destroy');
        });
    });
});
