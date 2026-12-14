<?php

use App\Http\Controllers\AppSettingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommunityServiceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentTemplateController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IncentiveController;
use App\Http\Controllers\InformationController;
use App\Http\Controllers\IntellectualPropertyController;
use App\Http\Controllers\LecturerManagementController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\PublicInformationController;
use App\Http\Controllers\PublicRepositoryController;
use App\Http\Controllers\PublicSubmissionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RevisionCommentController;
use App\Http\Controllers\RoleManagementController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\VerificationController;
use Illuminate\Support\Facades\Route;

// Landing page Sentra KI & Sitemap
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sitemap.xml', [HomeController::class, 'sitemap'])->name('sitemap');

// Direktori Publik Publikasi Ilmiah, Kekayaan Intelektual & Pengabdian Masyarakat
Route::get('/publikasi', [PublicRepositoryController::class, 'publications'])->name('public.publications.index');
Route::get('/haki', [PublicRepositoryController::class, 'ipr'])->name('public.ipr.index');
Route::get('/pengabdian', [PublicRepositoryController::class, 'communityServices'])->name('public.community-services.index');

// Pusat Informasi & Panduan Publik
Route::get('/informasi', [PublicInformationController::class, 'index'])->name('informasi.index');
Route::get('/informasi/{slug}', [PublicInformationController::class, 'show'])->name('informasi.show');
Route::get('/informasi/{slug}/unduh', [PublicInformationController::class, 'download'])->name('informasi.unduh');

// Pelacakan Status KI Real-Time Publik
Route::get('/tracking/status', [TrackingController::class, 'track'])->middleware('throttle:20,1')->name('tracking.status');
Route::post('/tracking/status', [TrackingController::class, 'track'])->middleware('throttle:20,1')->name('tracking.status.post');

// Pusat Unduh Dokumen & Template Resmi (Kompatibilitas Tautan Lama)
Route::get('/dokumen/unduh/{slug}', [PublicInformationController::class, 'download'])->name('dokumen.unduh');

// Pengajuan Permohonan Cepat KI Publik
Route::post('/permohonan/ajukan', [PublicSubmissionController::class, 'submit'])->middleware('throttle:5,1')->name('permohonan.ajukan');

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.post');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil Pengguna & Edit Akun
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/sync-academic', [ProfileController::class, 'syncAcademic'])->name('profile.sync-academic');

    // Dialog & Catatan Revisi Interaktif
    Route::post('/revisi/komentar', [RevisionCommentController::class, 'store'])->name('revisi.komentar.store');
    Route::get('/revisi/lampiran/{comment}', [RevisionCommentController::class, 'downloadAttachment'])->name('revisi.lampiran');

    // Unduhan Berkas Privat Pengabdian (diotorisasi untuk Pemilik, Verifikator, Admin & Pimpinan)
    Route::get('/dosen/pengabdian/{communityService}/file/{type}', [CommunityServiceController::class, 'downloadFile'])->name('dosen.community-services.file');

    // Modul Dosen
    Route::prefix('dosen')->name('dosen.')->middleware('role:dosen,admin_lppm')->group(function () {
        // Publikasi
        Route::get('/publikasi', [PublicationController::class, 'index'])->name('publications.index');
        Route::get('/publikasi/tambah', [PublicationController::class, 'create'])->name('publications.create');
        Route::post('/publikasi', [PublicationController::class, 'store'])->name('publications.store');
        Route::post('/publikasi/fetch-doi', [PublicationController::class, 'fetchDoi'])->name('publications.fetch-doi');
        Route::post('/publikasi/preview-import', [PublicationController::class, 'previewImport'])->name('publications.preview-import');
        Route::post('/publikasi/import', [PublicationController::class, 'executeImport'])->name('publications.import');
        Route::get('/publikasi/{publication}', [PublicationController::class, 'show'])->name('publications.show');
        Route::get('/publikasi/{publication}/edit', [PublicationController::class, 'edit'])->name('publications.edit');
        Route::put('/publikasi/{publication}', [PublicationController::class, 'update'])->name('publications.update');
        Route::delete('/publikasi/{publication}', [PublicationController::class, 'destroy'])->name('publications.destroy');
        Route::get('/publikasi/{publication}/file/{type}', [PublicationController::class, 'downloadFile'])->name('publications.file');

        // Hak Kekayaan Intelektual (KI)
        Route::get('/haki', [IntellectualPropertyController::class, 'index'])->name('ipr.index');
        Route::get('/haki/tambah', [IntellectualPropertyController::class, 'create'])->name('ipr.create');
        Route::post('/haki', [IntellectualPropertyController::class, 'store'])->name('ipr.store');
        Route::get('/haki/{intellectualProperty}', [IntellectualPropertyController::class, 'show'])->name('ipr.show');
        Route::get('/haki/{intellectualProperty}/edit', [IntellectualPropertyController::class, 'edit'])->name('ipr.edit');
        Route::put('/haki/{intellectualProperty}', [IntellectualPropertyController::class, 'update'])->name('ipr.update');
        Route::delete('/haki/{intellectualProperty}', [IntellectualPropertyController::class, 'destroy'])->name('ipr.destroy');
        Route::get('/haki/{intellectualProperty}/file/{type}', [IntellectualPropertyController::class, 'downloadFile'])->name('ipr.file');

        // Pengabdian kepada Masyarakat (PkM)
        Route::get('/pengabdian', [CommunityServiceController::class, 'index'])->name('community-services.index');
        Route::get('/pengabdian/tambah', [CommunityServiceController::class, 'create'])->name('community-services.create');
        Route::post('/pengabdian', [CommunityServiceController::class, 'store'])->name('community-services.store');
        Route::get('/pengabdian/{communityService}', [CommunityServiceController::class, 'show'])->name('community-services.show');
        Route::get('/pengabdian/{communityService}/edit', [CommunityServiceController::class, 'edit'])->name('community-services.edit');
        Route::put('/pengabdian/{communityService}', [CommunityServiceController::class, 'update'])->name('community-services.update');
        Route::delete('/pengabdian/{communityService}', [CommunityServiceController::class, 'destroy'])->name('community-services.destroy');

        // Pengajuan Insentif Dosen
        Route::middleware('incentive.enabled')->group(function () {
            Route::get('/insentif', [IncentiveController::class, 'dosenIndex'])->name('incentives.index');
            Route::get('/insentif/tambah', [IncentiveController::class, 'dosenCreate'])->name('incentives.create');
            Route::post('/insentif', [IncentiveController::class, 'dosenStore'])->name('incentives.store');
            Route::get('/insentif/{incentiveRequest}', [IncentiveController::class, 'dosenShow'])->name('incentives.show');
            Route::get('/insentif/{incentiveRequest}/file/{type}', [IncentiveController::class, 'downloadFile'])->name('incentives.file');
        });

        Route::get('/profil', fn () => redirect()->route('profile.edit'))->name('profile');
    });

    // Modul Verifikator
    Route::prefix('verifikasi')->name('verification.')->middleware('role:verifikator,admin_lppm')->group(function () {
        // Validasi Publikasi
        Route::get('/publikasi', [VerificationController::class, 'publicationsIndex'])->name('publications.index');
        Route::get('/publikasi/{publication}/review', [VerificationController::class, 'publicationReview'])->name('publications.review');
        Route::post('/publikasi/{publication}/verify', [VerificationController::class, 'publicationVerify'])->name('publications.verify');

        // Validasi KI
        Route::get('/haki', [VerificationController::class, 'iprIndex'])->name('ipr.index');
        Route::get('/haki/{intellectualProperty}/review', [VerificationController::class, 'iprReview'])->name('ipr.review');
        Route::post('/haki/{intellectualProperty}/verify', [VerificationController::class, 'iprVerify'])->name('ipr.verify');
        Route::get('/haki/{intellectualProperty}/surat-keterangan', [VerificationController::class, 'iprCertificate'])->name('ipr.certificate');

        // Validasi Pengabdian kepada Masyarakat
        Route::get('/pengabdian', [VerificationController::class, 'communityServicesIndex'])->name('community-services.index');
        Route::get('/pengabdian/{communityService}/review', [VerificationController::class, 'communityServiceReview'])->name('community-services.review');
        Route::post('/pengabdian/{communityService}/verify', [VerificationController::class, 'communityServiceVerify'])->name('community-services.verify');
        Route::get('/haki/{intellectualProperty}/file/{type}', [IntellectualPropertyController::class, 'downloadFile'])->name('ipr.file');

        // Pengabdian kepada Masyarakat (PkM)
        Route::get('/pengabdian', [CommunityServiceController::class, 'index'])->name('community-services.index');
        Route::get('/pengabdian/tambah', [CommunityServiceController::class, 'create'])->name('community-services.create');
        Route::post('/pengabdian', [CommunityServiceController::class, 'store'])->name('community-services.store');
        Route::get('/pengabdian/{communityService}', [CommunityServiceController::class, 'show'])->name('community-services.show');
        Route::get('/pengabdian/{communityService}/edit', [CommunityServiceController::class, 'edit'])->name('community-services.edit');
        Route::put('/pengabdian/{communityService}', [CommunityServiceController::class, 'update'])->name('community-services.update');
        Route::delete('/pengabdian/{communityService}', [CommunityServiceController::class, 'destroy'])->name('community-services.destroy');
        Route::get('/publikasi/{publication}/file/{type}', [PublicationController::class, 'downloadFile'])->name('publications.file');

        // Riwayat & Log
        Route::get('/riwayat', [VerificationController::class, 'logsIndex'])->name('logs');
        Route::get('/riwayat/download', [VerificationController::class, 'logsDownload'])->name('logs.download');
        Route::delete('/riwayat', [VerificationController::class, 'logsDestroy'])
            ->middleware('role:admin_lppm')
            ->name('logs.destroy');
    });

    // Modul Admin Sentra KI & LPPM
    Route::prefix('admin')->name('admin.')->middleware('role:admin_lppm,verifikator')->group(function () {
        // Financial records and bank details are restricted to Admin LPPM.
        Route::middleware(['role:admin_lppm', 'incentive.enabled'])->group(function () {
            Route::get('/insentif', [IncentiveController::class, 'adminIndex'])->name('incentives.index');
            Route::get('/insentif/{incentiveRequest}', [IncentiveController::class, 'adminShow'])->name('incentives.show');
            Route::post('/insentif/{incentiveRequest}/process', [IncentiveController::class, 'adminProcess'])->name('incentives.process');
            Route::get('/insentif/{incentiveRequest}/file/{type}', [IncentiveController::class, 'downloadFile'])->name('incentives.file');
        });

        // Master data and user accounts contain privileged records; restrict them to Admin LPPM.
        Route::middleware('role:admin_lppm')->group(function () {
            Route::get('/master-data', [MasterDataController::class, 'index'])->name('master.index');
            Route::post('/master-data/skema', [MasterDataController::class, 'storeScheme'])->name('master.scheme.store');
            Route::put('/master-data/skema/{scheme}', [MasterDataController::class, 'updateScheme'])->name('master.scheme.update');
            Route::delete('/master-data/skema/{scheme}', [MasterDataController::class, 'destroyScheme'])->name('master.scheme.destroy');
            Route::post('/master-data/fakultas', [MasterDataController::class, 'storeFaculty'])->name('master.faculty.store');
            Route::put('/master-data/fakultas/{faculty}', [MasterDataController::class, 'updateFaculty'])->name('master.faculty.update');
            Route::delete('/master-data/fakultas/{faculty}', [MasterDataController::class, 'destroyFaculty'])->name('master.faculty.destroy');
            Route::post('/master-data/prodi', [MasterDataController::class, 'storeDepartment'])->name('master.department.store');
            Route::put('/master-data/prodi/{department}', [MasterDataController::class, 'updateDepartment'])->name('master.department.update');
            Route::delete('/master-data/prodi/{department}', [MasterDataController::class, 'destroyDepartment'])->name('master.department.destroy');

            Route::get('/dosen', [LecturerManagementController::class, 'index'])->name('lecturers.index');
            Route::post('/dosen', [LecturerManagementController::class, 'store'])->name('lecturers.store');
            Route::put('/dosen/{lecturer}', [LecturerManagementController::class, 'update'])->name('lecturers.update');
            Route::post('/dosen/{lecturer}/toggle-status', [LecturerManagementController::class, 'toggleStatus'])->name('lecturers.toggle-status');
            Route::post('/dosen/{lecturer}/sync-academic', [LecturerManagementController::class, 'syncAcademic'])->name('lecturers.sync-academic');
            Route::post('/dosen/sync-all', [LecturerManagementController::class, 'syncAll'])->name('lecturers.sync-all');

            Route::get('/manajemen-role', [RoleManagementController::class, 'index'])->name('roles.index');
            Route::put('/manajemen-role/{user}', [RoleManagementController::class, 'update'])->name('roles.update');
        });

        // Kelola Pusat Informasi & Template Dokumen (Khusus Admin LPPM)
        Route::prefix('informasi')->name('informasi.')->middleware('role:admin_lppm')->group(function () {
            Route::get('/', [InformationController::class, 'index'])->name('index');
            Route::post('/', [InformationController::class, 'store'])->name('store');
            Route::put('/{informasi}', [InformationController::class, 'update'])->name('update');
            Route::delete('/{informasi}', [InformationController::class, 'destroy'])->name('destroy');
            Route::post('/{informasi}/toggle-status', [InformationController::class, 'toggleStatus'])->name('toggle-status');
        });

        // Pengaturan Aplikasi, Identitas Institusi & Pimpinan LPPM (Khusus Admin LPPM)
        Route::prefix('pengaturan')->name('settings.')->middleware('role:admin_lppm')->group(function () {
            Route::get('/', [AppSettingController::class, 'index'])->name('index');
            Route::post('/', [AppSettingController::class, 'update'])->name('update');
            Route::post('/bersihkan-cache', [AppSettingController::class, 'clearCache'])->name('clear-cache');
            Route::post('/reset/{type}', [AppSettingController::class, 'resetFile'])->name('reset-file');
        });
    });

    // Modul Pimpinan & Laporan
    Route::prefix('laporan')->name('reports.')->middleware('role:pimpinan,admin_lppm,verifikator')->group(function () {
        Route::get('/iku', [ReportController::class, 'iku'])->name('iku');
        Route::get('/rekap', [ReportController::class, 'summary'])->name('summary');
        Route::get('/rekap/export', [ReportController::class, 'export'])->name('export');
    });
});
