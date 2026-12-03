<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminEventController;
use App\Http\Controllers\AdminRegistrationController;
use App\Http\Controllers\AdminScanController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\AdminCertificateController;
use App\Http\Controllers\PartnershipController;
use App\Http\Controllers\AdminPartnershipController;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\UserAccountController;

/*
|--------------------------------------------------------------------------
| Web Routes - Event.YogyaGrandKarawang
|--------------------------------------------------------------------------
*/

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/events/{slug}', [EventController::class, 'show'])->name('events.show');
Route::get('/kerjasama-event', [PartnershipController::class, 'index'])->name('partnerships.index');
Route::post('/kerjasama-event', [PartnershipController::class, 'store'])->name('partnerships.store');
Route::post('/events/{slug}/register', [EventController::class, 'register'])->name('events.register')->middleware('auth');
Route::get('/tickets/{reg_code}', [TicketController::class, 'show'])->name('tickets.show');
Route::get('/check-certificate', [CertificateController::class, 'search'])->name('certificates.search');
Route::get('/verify/{token}', [CertificateController::class, 'verify'])->name('certificates.verify');
Route::get('/certificates/{id}/download', [CertificateController::class, 'downloadPdf'])->name('certificates.download');
Route::get('/sertifikat/{token}/unduh', [CertificateController::class, 'downloadByToken'])->name('certificates.download_token');

// Scanner API endpoint (CSRF exempt or verified)
Route::post('/api/checkin', [AdminScanController::class, 'processCheckIn'])->name('api.checkin');

// Admin Auth Routes
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// Login Pengunjung (terpisah dari admin)
Route::get('/masuk/google', [UserAuthController::class, 'redirectToGoogle'])->name('user.google.redirect');
Route::get('/masuk/google/callback', [UserAuthController::class, 'handleGoogleCallback'])->name('user.google.callback');
Route::post('/keluar', [UserAuthController::class, 'logout'])->name('user.logout');

// Akun Pengunjung (wajib login Google)
Route::middleware('auth')->prefix('akun')->name('user.')->group(function () {
    Route::get('/', [UserAccountController::class, 'index'])->name('account');
    Route::get('/tiket/{reg_code}', [UserAccountController::class, 'ticket'])->name('ticket');
});

// Protected Admin Routes
Route::middleware(['admin.auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Events Management
    Route::get('/events', [AdminEventController::class, 'index'])->name('events.index');
    Route::get('/events/create', [AdminEventController::class, 'create'])->name('events.create');
    Route::post('/events', [AdminEventController::class, 'store'])->name('events.store');
    Route::get('/events/{id}/edit', [AdminEventController::class, 'edit'])->name('events.edit');
    Route::put('/events/{id}', [AdminEventController::class, 'update'])->name('events.update');
    Route::get('/events/{id}/qr-svg', [AdminEventController::class, 'getQrSvg'])->name('events.qr_svg');
    Route::post('/events/{id}/quick-schedule', [AdminEventController::class, 'quickSchedule'])->name('events.quick_schedule');
    Route::delete('/events/{id}', [AdminEventController::class, 'destroy'])->name('events.destroy');

    // Arsip Acara (acara lama disembunyikan, sertifikat tetap berlaku)
    Route::get('/arsip-acara', [AdminEventController::class, 'archived'])->name('events.archived');
    Route::post('/events/{id}/archive', [AdminEventController::class, 'archive'])->name('events.archive');
    Route::post('/events/{id}/restore', [AdminEventController::class, 'restore'])->name('events.restore');

    // Registrations & Attendance Monitoring (Wadah Peserta)
    Route::get('/registrations', [AdminRegistrationController::class, 'index'])->name('registrations.index');
    Route::get('/registrations/export', [AdminRegistrationController::class, 'export'])->name('registrations.export');
    Route::get('/events/{id}/participants', function ($id) {
        return redirect()->route('admin.registrations.index', ['event_id' => $id]);
    })->name('events.participants');
    Route::post('/registrations/{id}/checkin', [AdminRegistrationController::class, 'toggleCheckIn'])->name('registrations.checkin');
    Route::post('/registrations/{id}/payment', [AdminRegistrationController::class, 'updatePayment'])->name('registrations.payment');
    Route::post('/registrations/{id}/award', [AdminRegistrationController::class, 'updateAward'])->name('registrations.award');
    Route::delete('/registrations/{id}', [AdminRegistrationController::class, 'destroy'])->name('registrations.destroy');

    // Entrance Camera Scanner
    Route::get('/scan', [AdminScanController::class, 'index'])->name('scan');

    // Attendance Reports & Official PDF
    Route::get('/reports/attendance', [AdminReportController::class, 'attendance'])->name('reports.attendance');

    // Generator & Cetak Sertifikat Peserta (Reguler)
    Route::get('/certificates/print', [AdminCertificateController::class, 'index'])->name('certificates.print_hub');
    Route::post('/certificates/{id}/template', [AdminCertificateController::class, 'uploadTemplate'])->name('certificates.upload_template');
    Route::delete('/certificates/{id}/template', [AdminCertificateController::class, 'deleteTemplate'])->name('certificates.delete_template');
    Route::post('/certificates/{id}/settings', [AdminCertificateController::class, 'saveSettings'])->name('certificates.save_settings');
    Route::get('/certificates/{id}/zip', [AdminCertificateController::class, 'downloadZip'])->name('certificates.zip');

    // Generator & Cetak Sertifikat Juara (Khusus Pemenang Lomba)
    Route::get('/certificates/winners', [AdminCertificateController::class, 'winnerHub'])->name('certificates.winner_hub');
    Route::post('/certificates/{id}/winner-template', [AdminCertificateController::class, 'uploadWinnerTemplate'])->name('certificates.upload_winner_template');
    Route::get('/certificates/{id}/winners-zip', [AdminCertificateController::class, 'downloadWinnerZip'])->name('certificates.winner_zip');

    // Pengajuan Kerjasama Event
    Route::get('/partnerships', [AdminPartnershipController::class, 'index'])->name('partnerships.index');
    Route::patch('/partnerships/{id}/status', [AdminPartnershipController::class, 'updateStatus'])->name('partnerships.update_status');
    Route::delete('/partnerships/{id}', [AdminPartnershipController::class, 'destroy'])->name('partnerships.destroy');
});
