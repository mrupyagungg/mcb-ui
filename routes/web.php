<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\Admin\KotaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\HRDController;
use App\Http\Controllers\KPIController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\TeamManagementController;
use App\Http\Controllers\CoordinatorKPIController;
use App\Http\Controllers\EmployeeTaskController;


/*
|--------------------------------------------------------------------------
| Halaman Awal
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
// Route::get('/employee/login', [EmployeeController::class, 'showLoginForm'])->name('employee.login');
Route::get('/employee/attendance', [DashboardController::class, 'index'])->name('employee.attendance');

// Opsi 1: Arahkan otomatis ke halaman Login
// Route::get('/', function () {
//     return redirect()->route('login');
// })->name('home');

Route::get('/', function () {
    return view('mcb-ui.landing'); // Sesuaikan dengan nama file aslinya (misal: index.blade.php -> 'mcb-ui.index')
})->name('home');

// Rute Menu Navigasi Lainnya
Route::get('/about', function () {
    return view('mcb-ui.about'); // Pastikan file resources/views/mcb-ui/about.blade.php ada
});

Route::get('/service', function () {
    return view('mcb-ui.service');
});

Route::get('/team', function () {
    return view('mcb-ui.team');
});

Route::get('/portfolio', function () {
    return view('mcb-ui.portfolio');
});

Route::get('/contact', function () {
    return view('mcb-ui.contact');
});
Route::get('/blog', function () {
    return view('mcb-ui.blog');
});

// Route::get('/api/news', [NewsController::class, 'index']);

Route::get('/single', function () {
    return view('mcb-ui.single');
});


/*
|--------------------------------------------------------------------------
| Semua User Login
|--------------------------------------------------------------------------
*/
// CONTOH BENAR (Menggunakan Controller):
Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Daftar & Manajemen Template
    Route::get('/templates', [MasterDataController::class, 'listTemplates'])->name('template.index');
    Route::get('/templates/download/{filename}', [MasterDataController::class, 'downloadTemplate'])->name('template.download');

    // Route yang sudah ada sebelumnya...
    Route::get('/template-upload', [MasterDataController::class, 'uploadTemplateForm'])->name('template.upload');
    Route::post('/template-upload', [MasterDataController::class, 'uploadTemplate'])->name('template.store');
    Route::post('/export-bulk-atp', [MasterDataController::class, 'exportBulkAtp'])->name('export.bulk.atp');
});

Route::middleware(['auth'])->group(function () {


    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {

        // ================= CWATP =================
        Route::get('/cwatp', [AdminController::class, 'index'])->name('cwatp');

        // TAMBAHKAN 2 BARIS INI:
        Route::get('/cwatp/checklist-pole', [AdminController::class, 'checklistPole'])->name('cwatp.checklist-pole');
        Route::post('/cwatp/export-pole', [AdminController::class, 'exportPole'])->name('cwatp.export-pole');

        Route::post('/cwatp/export', [AdminController::class, 'exportAtp'])->name('cwatp.export');
        Route::post('/cwatp/export-bulk', [AdminController::class, 'exportBulkAtp'])->name('cwatp.export-bulk');

        // ================= OPMC =================
        Route::get('/opmc', [AdminController::class, 'opmcIndex'])->name('opmc');
        Route::post('/opmc/export-bulk', [AdminController::class, 'exportBulkOpmc'])->name('opmc.export-bulk');

        // ================= OPMC Reader =================
        Route::prefix('opmc-reader')->name('opmc.reader.')->group(function () {
            Route::get('/', [AdminController::class, 'opmcReaderIndex'])->name('index');
            Route::post('/process', [AdminController::class, 'opmcReaderProcess'])->name('process');

            Route::post('/generate-otdr-pdf', [AdminController::class, 'generateOtdrPdf'])
                ->name('generate-otdr-pdf');
        });

        // ================= FITUR: OCR FOTO KE EXCEL =================
        Route::get('/opmc/ocr', [AdminController::class, 'opmcOcrIndex'])->name('opmc.ocr');
        Route::post('/opmc/process-ocr', [AdminController::class, 'processOcr'])->name('opmc.process-ocr');
        Route::post('/opmc/generate-excel', [AdminController::class, 'generateExcel'])->name('opmc.generate-excel');
    });

    // EMPLOYEE
    Route::middleware(['role:employee'])
        ->prefix('employee')
        ->group(function () {

            // DASHBOARD
            Route::get('/dashboard', [AbsensiController::class, 'dashboard'])
                ->name('employee.dashboard');
            // ABSENSI
            Route::get('/attendance', [AbsensiController::class, 'index'])
                ->name('employee.attendance');
            // RIWAYAT ABSENSI
            Route::get('/riwayat', [AbsensiController::class, 'riwayat'])
                ->name('employee.history');
            // PROFILE
            Route::get('/profile', [AbsensiController::class, 'profile'])
                ->name('employee.profile');
            Route::put('/profile/update', [AbsensiController::class, 'updateProfile'])
                ->name('employee.profile.update');
            Route::put('/profile/password', [AbsensiController::class, 'updatePassword'])
                ->name('employee.profile.password');
            // SUPPORTING DOCUMENTS
            Route::get('/supporting-documents', [AbsensiController::class, 'supportingDocuments'])
                ->name('employee.supportingdocuments');
            Route::post('/supporting-documents/generate', [AbsensiController::class, 'generateSupportingDocuments'])
                ->name('employee.supportingdocuments.generate');
            Route::post('/supporting-documents/store', [AbsensiController::class, 'storeSupportingDocuments'])
                ->name('employee.supportingdocuments.store');

            // TUGAS EMPLOYEE
            Route::prefix('tugas')->name('employee.tasks.')->group(function () {
                // Daftar tugas
                Route::get('/', [EmployeeTaskController::class, 'index'])
                    ->name('index');
                // Tambah tugas mandiri
                Route::get('/tambah-mandiri', [EmployeeTaskController::class, 'createSelf'])
                    ->name('create-self');
                Route::post('/tambah-mandiri', [EmployeeTaskController::class, 'storeSelf'])
                    ->name('store-self');
                // Detail tugas
                Route::get('/{id}', [EmployeeTaskController::class, 'show'])
                    ->whereNumber('id')
                    ->name('show');
                // Mulai tugas
                Route::post('/{id}/start', [EmployeeTaskController::class, 'start'])
                    ->whereNumber('id')
                    ->name('start');
                // Kirim hasil tugas
                Route::post('/{id}/submit', [EmployeeTaskController::class, 'submit'])
                    ->whereNumber('id')
                    ->name('submit');
                // Edit tugas mandiri
                Route::get('/{id}/edit', [EmployeeTaskController::class, 'edit'])
                    ->whereNumber('id')
                    ->name('edit');
                // Update tugas mandiri
                Route::put('/{id}/update', [EmployeeTaskController::class, 'update'])
                    ->whereNumber('id')
                    ->name('update');
            });
        });


    // ABSENSI
    Route::middleware('auth')->group(function () {

        Route::post('/absensi/masuk', [AbsensiController::class, 'masuk'])
            ->name('absensi.masuk');

        Route::post('/absensi/keluar', [AbsensiController::class, 'keluar'])
            ->name('absensi.keluar');

    });


    // ======================================================
    // TEAM MANAGEMENT
    // ======================================================

    Route::middleware(['auth'])
        ->prefix('hrd/team-management')
        ->name('hrd.team-management.')
        ->group(function () {

            // Halaman utama
            Route::get('/', [TeamManagementController::class, 'index'])
                ->name('index');

            // Membuat tim
            Route::post('/', [TeamManagementController::class, 'store'])
                ->name('store');

            // Mengubah tim
            Route::put('/{team}', [TeamManagementController::class, 'update'])
                ->name('update');

            // Menonaktifkan tim
            Route::delete('/{team}', [TeamManagementController::class, 'destroy'])
                ->name('destroy');

            // Menambahkan anggota
            Route::post('/{team}/members', [TeamManagementController::class, 'addMember'])
                ->name('members.store');

            // Memindahkan anggota
            Route::post('/members/{teamMember}/transfer', [TeamManagementController::class, 'transferMember'])
                ->name('members.transfer');

            // Mengeluarkan anggota
            Route::delete('/members/{teamMember}', [TeamManagementController::class, 'removeMember'])
                ->name('members.remove');
        });



    Route::middleware(['auth'])
        ->prefix('hrd/team-management')
        ->name('hrd.team-management.')
        ->group(function () {

            // Halaman utama
            Route::get('/', [TeamManagementController::class, 'index'])
                ->name('index');

            // Membuat tim
            Route::post('/', [TeamManagementController::class, 'store'])
                ->name('store');

            // Mengedit tim
            Route::put('/{team}', [TeamManagementController::class, 'update'])
                ->name('update');

            // Menonaktifkan tim
            Route::patch('/{team}/deactivate', [TeamManagementController::class, 'deactivate'])
                ->name('deactivate');

            // Mengaktifkan kembali tim
            Route::patch('/{team}/activate', [TeamManagementController::class, 'activate'])
                ->name('activate');

            // Menghapus tim secara permanen
            Route::delete('/{team}', [TeamManagementController::class, 'destroy'])
                ->name('destroy');

            // Menambahkan anggota ke tim
            Route::post('/{team}/members', [TeamManagementController::class, 'addMember'])
                ->name('members.store');

            // Memindahkan anggota ke tim lain
            Route::post('/members/{teamMember}/transfer', [TeamManagementController::class, 'transferMember'])
                ->name('members.transfer');

            // Mengeluarkan anggota dari tim
            Route::delete('/members/{teamMember}', [TeamManagementController::class, 'removeMember'])
                ->name('members.remove');

            // Menghapus riwayat penempatan anggota
            Route::delete('/members/{teamMember}/history', [TeamManagementController::class, 'destroyMemberHistory'])
                ->name('members.destroy');

        });



    /*
    |--------------------------------------------------------------------------
    | HRD
    |--------------------------------------------------------------------------
    */

    Route::prefix('hrd')->name('hrd.')->middleware(['auth', 'role:hrd'])->group(function () {

        // DASHBOARD HRD
        Route::get('/dashboard', [HRDController::class, 'dashboard'])->name('dashboard');

        // DATA KARYAWAN
        Route::get('/karyawan', [HRDController::class, 'karyawan'])->name('karyawan');
        Route::post('/karyawan', [HRDController::class, 'storeKaryawan'])->name('karyawan.store');
        Route::post('/karyawan/import', [HRDController::class, 'importKaryawan'])->name('karyawan.import');
        Route::put('/karyawan/{id}', [HRDController::class, 'updateKaryawan'])->name('karyawan.update');
        Route::delete('/karyawan/{id}', [HRDController::class, 'destroyKaryawan'])->name('karyawan.destroy');
        // RIWAYAT ABSENSI
        Route::get('/riwayat-absensi', [HRDController::class, 'riwayatAbsensi'])->name('riwayat-absensi');

        // IMPORT EXPORT KARYAWAN
        Route::post('/karyawan/import', [HRDController::class, 'importKaryawan'])->name('karyawan.import');
        Route::get('/karyawan/export', [HRDController::class, 'exportKaryawan'])->name('karyawan.export');
        Route::get('/karyawan/template', [HRDController::class, 'templateKaryawan'])->name('karyawan.template');

        /*
        |--------------------------------------------------------------------------
        | HRD - ASSETS MANAGEMENT
        |--------------------------------------------------------------------------
        */

        Route::get('/assets', [HRDController::class, 'assets'])->name('assets');
        Route::post('/assets', [HRDController::class, 'storeAsset'])->name('assets.store');
        Route::get('/assets/{asset}/edit', [HRDController::class, 'editAsset'])->name('assets.edit');
        Route::put('/assets/{asset}', [HRDController::class, 'updateAsset'])->name('assets.update');
        Route::delete('/assets/{asset}', [HRDController::class, 'destroyAsset'])->name('assets.destroy');
        Route::post('/assets/import', [HRDController::class, 'importAssets'])
            ->name('assets.import');
        /*
        |--------------------------------------------------------------------------
        | KPI
        |--------------------------------------------------------------------------
        */

        // Route::prefix('kpi')->name('kpi.')->group(function () {

        //     Route::get('/dashboard', [KPIController::class, 'dashboard'])->name('dashboard');
        //     Route::get('/penilaian', [KPIController::class, 'penilaian'])->name('penilaian');
        //     Route::get('/rekapitulasi', [KPIController::class, 'rekapitulasi'])->name('rekapitulasi');
        //     Route::post('/penilaian', [KPIController::class, 'storePenilaian'])
        //         ->name('penilaian.store');
        //     Route::post('/kpi/penilaian', [KPIController::class, 'storePenilaian'])
        //         ->name('kpi.penilaian.store');
        //     Route::get('/rekapitulasi', [KPIController::class, 'rekapitulasi'])
        //         ->name('rekapitulasi');
        //     // PENGATURAN INDIKATOR
        //     Route::get('/indikator', [KPIController::class, 'indikator'])->name('indikator');
        //     Route::post('/indikator', [KPIController::class, 'storeIndikator'])->name('indikator.store');
        //     Route::put('/indikator/{id}', [KPIController::class, 'updateIndikator'])->name('indikator.update');
        //     Route::delete('/indikator/{id}', [KPIController::class, 'destroyIndikator'])->name('indikator.destroy');

        // });

        // kpi hrd
        Route::prefix('kpi')->name('kpi.')->group(function () {
            Route::get('/dashboard', [KPIController::class, 'dashboard'])->name('dashboard');
            Route::get('/penilaian', [KPIController::class, 'penilaian'])->name('penilaian');
            Route::get('/rekapitulasi', [KPIController::class, 'rekapitulasi'])->name('rekapitulasi');
            Route::get('/indikator', [KPIController::class, 'indikator'])
                ->name('indikator');

            Route::post('/indikator', [KPIController::class, 'storeIndikator'])
                ->name('indikator.store');

            Route::put('/indikator/{id}', [KPIController::class, 'updateIndikator'])
                ->name('indikator.update');

            Route::delete('/indikator/{id}', [KPIController::class, 'destroyIndikator'])
                ->name('indikator.destroy');

        });
        // LAPORAN HRD
        Route::get('/laporan', [HRDController::class, 'laporan'])->name('laporan');

    });


    Route::middleware(['auth', 'role:coordinator'])
        ->prefix('coordinator')
        ->name('coordinator.')
        ->group(function () {

            // ==========================================
            // DASHBOARD UTAMA COORDINATOR
            // ==========================================
            Route::get('/dashboard', [CoordinatorKPIController::class, 'dashboard'])
                ->name('dashboard');


            // ==========================================
            // MENU KPI
            // ==========================================
            Route::prefix('kpi')->name('kpi.')->group(function () {

                // Dashboard KPI
                Route::get('/dashboard', [CoordinatorKPIController::class, 'dashboard'])
                    ->name('dashboard');

                // Halaman penilaian KPI
                Route::get('/penilaian', [CoordinatorKPIController::class, 'penilaian'])
                    ->name('penilaian');

                // Simpan penilaian KPI
                Route::post('/penilaian', [CoordinatorKPIController::class, 'storePenilaian'])
                    ->name('penilaian.store');

                // Rekapitulasi KPI
                Route::get('/rekapitulasi', [CoordinatorKPIController::class, 'rekapitulasi'])
                    ->name('rekapitulasi');
            });


            // ==========================================
            // MENU TUGAS ANGGOTA
            // ==========================================
            Route::prefix('tasks')->name('tasks.')->group(function () {

                // Dashboard tugas anggota
                Route::get('/dashboard', [CoordinatorKPIController::class, 'tugasDashboard'])
                    ->name('dashboard');

                // Daftar tugas anggota
                Route::get('/', [CoordinatorKPIController::class, 'tugasIndex'])
                    ->name('index');

                // Simpan tugas baru
                Route::post('/', [CoordinatorKPIController::class, 'tugasStore'])
                    ->name('store');

                // Detail tugas
                Route::get('/{id}', [CoordinatorKPIController::class, 'tugasShow'])
                    ->whereNumber('id')
                    ->name('show');

                // Setujui tugas
                Route::post('/{id}/setujui', [CoordinatorKPIController::class, 'tugasApprove'])
                    ->whereNumber('id')
                    ->name('approve');

                // Minta revisi tugas
                Route::post('/{id}/revisi', [CoordinatorKPIController::class, 'tugasRevision'])
                    ->whereNumber('id')
                    ->name('revision');
            });

        });

    Route::get('/foto-absensi/{folder}/{filename}', function ($folder, $filename) {
        abort_unless(in_array($folder, ['masuk', 'keluar']), 404);

        abort_unless(
            preg_match('/^[a-zA-Z0-9_.-]+$/', $filename),
            404
        );

        $path = storage_path("app/public/absensi/{$folder}/{$filename}");

        abort_unless(File::exists($path), 404);

        return Response::file($path, [
            'Content-Type' => File::mimeType($path),
            'Cache-Control' => 'public, max-age=3600',
        ]);
    })->name('foto.absensi');


});


require __DIR__ . '/auth.php';