<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\PatientController;
use App\Http\Controllers\Admin\PregnancyController;
use App\Http\Controllers\Admin\ExaminationController;
use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Admin\QueueController;
use App\Http\Controllers\Admin\DeliveryController;
use App\Http\Controllers\Admin\ImmunizationController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\SuperAdmin\UserController;
use App\Http\Controllers\Pasien\PasienDashboardController;
use App\Http\Controllers\Pasien\PasienAppointmentController;

Route::get('/', fn() => redirect()->route('login'));

Route::middleware(['auth', 'active'])->group(function () {

    // Dashboard — redirect sesuai role
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ── Super Admin ──────────────────────────────────────────
    Route::middleware(['role:super_admin'])->prefix('super-admin')->name('super-admin.')->group(function () {
        Route::resource('users', UserController::class);
        Route::get('audit-log', [UserController::class, 'auditLog'])->name('audit-log');
        Route::post('backup', [UserController::class, 'backup'])->name('backup');
    });

    // ── Admin ─────────────────────────────────────────────────
    Route::middleware(['role:admin|super_admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('patients', PatientController::class);
        Route::resource('pregnancies', PregnancyController::class);
        Route::resource('examinations', ExaminationController::class);
        Route::resource('deliveries', DeliveryController::class);
        Route::resource('immunizations', ImmunizationController::class);
        Route::resource('appointments', AppointmentController::class);
        Route::resource('invoices', InvoiceController::class);
        Route::resource('queues', QueueController::class);
       // Hapus 2 baris berikut jika sudah siap dengan view super-admin.users.index
       // Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
       // Route::get('reports/export/{type}', [ReportController::class, 'export'])->name('reports.export');
        Route::post('queues/{queue}/panggil', [QueueController::class, 'panggil'])->name('queues.panggil');
        Route::get('invoices/{invoice}/pdf', [InvoiceController::class, 'downloadPdf'])->name('invoices.pdf');
        Route::post('invoices/{invoice}/bayar-tunai', [InvoiceController::class, 'bayarTunai'])->name('invoices.bayar-tunai');
        Route::get('invoices/laporan-harian', [InvoiceController::class, 'laporanHarian'])->name('invoices.laporan-harian');
        
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/export/{type}', [ReportController::class, 'export'])->name('reports.export');

        Route::post('appointments/{appointment}/kirim-wa', [NotificationController::class, 'kirimKonfirmasiBooking'])
            ->name('notifications.konfirmasi-booking');
        Route::post('invoices/{invoice}/kirim-wa', [NotificationController::class, 'kirimTagihan'])
            ->name('notifications.kirim-tagihan');
        Route::get('notifications/log', [NotificationController::class, 'logIndex'])
            ->name('notifications.log');
    });

    // Midtrans webhook — tidak perlu auth
    Route::post('midtrans/webhook', [InvoiceController::class, 'midtransWebhook'])
        ->name('midtrans.webhook')
        ->withoutMiddleware(['auth', 'active']);


    // ── Pasien ────────────────────────────────────────────────
    Route::middleware(['role:pasien'])->prefix('pasien')->name('pasien.')->group(function () {
        Route::get('dashboard', [PasienDashboardController::class, 'index'])->name('dashboard');
        Route::get('riwayat', [PasienDashboardController::class, 'riwayat'])->name('riwayat');
        Route::get('tagihan', [PasienDashboardController::class, 'tagihan'])->name('tagihan');
        Route::get('imunisasi', [PasienDashboardController::class, 'imunisasi'])->name('imunisasi');
        Route::resource('appointments', PasienAppointmentController::class)->only(['index', 'create', 'store']);
        Route::get('hasil/{examination}/download', [PasienDashboardController::class, 'downloadHasil'])->name('hasil.download');
        Route::get('pasien/tagihan/{invoice}', [PasienDashboardController::class, 'showTagihan'])->name('tagihan.show');    
    });
});

require __DIR__.'/auth.php';
