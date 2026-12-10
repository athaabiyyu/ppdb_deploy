<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PPDBController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminHomeSettingController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AdminAuthController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [PPDBController::class, 'index'])->name('home');

Route::get('/cek-storage', function () {
    $targetFolder = base_path('storage/app/public');
    $linkFolder = $_SERVER['DOCUMENT_ROOT'] . '/storage';
    symlink($targetFolder, $linkFolder);
    return 'Symlink berhasil dibuat!';
});

Route::get('/daftar/{jenjang}', [PPDBController::class, 'pilihJenjang'])->name('pilih.jenjang');
Route::post('/pilih-lembaga', [PPDBController::class, 'pilihLembaga'])->name('pilih.lembaga');

Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/pengumuman/{id}', [AnnouncementController::class, 'show'])->name('announcements.show');

Route::get('/login-pendaftar', [PPDBController::class, 'loginForm'])->name('login.pendaftar');
Route::post('/login-pendaftar', [PPDBController::class, 'loginPendaftar'])->name('login.pendaftar.store');
Route::post('/logout-pendaftar', [PPDBController::class, 'logoutPendaftar'])->name('logout.pendaftar');

/*
|--------------------------------------------------------------------------
| STUDENT ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['student.session'])->group(function () {
    Route::get('/form-data-pribadi/{id}/{jenjang}', [PPDBController::class, 'formDataPribadi'])
        ->name('form.data.pribadi')
        ->middleware('student.access:id');

    // POST routes - TIDAK PERLU middleware student.access karena tidak ada ID di path
    Route::post('/form-data-pribadi/store', [PPDBController::class, 'storeDataPribadi'])
        ->name('form.data.pribadi.store');

    Route::get('/form-ortu/{id}', [PPDBController::class, 'formOrtu'])
        ->name('form.ortu')
        ->middleware('student.access:id');

    Route::post('/form-ortu/store', [PPDBController::class, 'storeOrtu'])
        ->name('form.ortu.store');

    Route::get('/form-dokumen/{id}', [PPDBController::class, 'formDokumen'])
        ->name('form.dokumen')
        ->middleware('student.access:id');

    Route::post('/form-dokumen/store', [PPDBController::class, 'storeDokumen'])
        ->name('form.dokumen.store');

    Route::get('/biodata/{id}', [PPDBController::class, 'biodata'])
        ->name('biodata')
        ->middleware('student.access:id');

    Route::put('/biodata/{id}/update', [PPDBController::class, 'updateBiodata'])
        ->name('biodata.update')
        ->middleware('student.access:id');

    Route::put('/biodata/{id}/update-dokumen', [PPDBController::class, 'updateDokumen'])
        ->name('biodata.update.dokumen')
        ->middleware('student.access:id');

    Route::get('/cetak/{id}', [PPDBController::class, 'cetak'])
        ->name('cetak')
        ->middleware('student.access:id');

    Route::get('/siswa/{id}/download', [PPDBController::class, 'downloadPdf'])
        ->name('students.download')
        ->middleware('student.access:id');
});

/*
|--------------------------------------------------------------------------
| ADMIN AUTH
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login']);
});

/*
|--------------------------------------------------------------------------
| ADMIN BASE (LOGIN WAJIB)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {

    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    Route::get('/edit-profile', [AdminAuthController::class, 'editProfile'])->name('editProfile');
    Route::post('/update-profile', [AdminAuthController::class, 'updateProfile'])->name('updateProfile');

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD (SUPER ADMIN & ADMIN SEKOLAH)
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/data-siswa', [AdminController::class, 'dataSiswa'])->name('data_siswa');
    Route::get('/api/student/{id}/detail', [AdminController::class, 'getStudentDetail'])->name('student_detail');
    Route::get('/export-csv/{lembaga}', [AdminController::class, 'exportCSV'])->name('export_csv');
    Route::get('/siswa/{id}/print', [AdminController::class, 'adminPrintPdf'])->name('siswa.print');
    Route::get('/siswa/{id}/edit', [AdminController::class, 'adminEditForm'])->name('siswa.edit');
    Route::put('/siswa/{id}', [AdminController::class, 'adminUpdateStudent'])->name('siswa.update');
    Route::get('/pendaftaran/tambah', [AdminController::class, 'createRegistrationForm'])->name('pendaftaran.create');

    /*
    |--------------------------------------------------------------------------
    | SUPER ADMIN ONLY
    |--------------------------------------------------------------------------
    */
    Route::middleware('admin.role:super_admin')->group(function () {

        Route::post('/api/student/delete-from-school', [AdminController::class, 'deleteStudentFromSchool'])
            ->name('delete_student_from_school');

        Route::post('/api/lembaga/delete-all', [AdminController::class, 'deleteAllFromSchool'])
            ->name('delete_all_from_school');

        Route::get('/role-management', [AdminAuthController::class, 'manageRoles'])->name('manageRoles');
        Route::post('/role/{id}/update', [AdminAuthController::class, 'updateRole'])->name('updateRole');

        /*
        |--------------------------------------------------------------------------
        | HOME SETTINGS
        |--------------------------------------------------------------------------
        */
        Route::prefix('home-settings')->name('home_settings.')->group(function () {
            Route::get('/', [AdminHomeSettingController::class, 'index'])->name('index');
            Route::post('/hero', [AdminHomeSettingController::class, 'storeHeroImage'])->name('hero.store');
            Route::delete('/hero', [AdminHomeSettingController::class, 'deleteHeroImage'])->name('hero.destroy');
            Route::post('/requirement', [AdminHomeSettingController::class, 'storeRequirement'])->name('requirement.store');
            Route::delete('/requirement/{id}', [AdminHomeSettingController::class, 'deleteRequirement'])->name('requirement.destroy');
            Route::patch('/requirements/{id}/update', [AdminHomeSettingController::class, 'updateRequirement'])->name('requirement.update');
            Route::post('/flow', [AdminHomeSettingController::class, 'storeFlow'])->name('flow.store');
            Route::delete('/flow/{id}', [AdminHomeSettingController::class, 'deleteFlow'])->name('flow.destroy');
            Route::patch('/flows/{id}/update', [AdminHomeSettingController::class, 'updateFlow'])->name('flow.update');
            Route::post('/toggle-register-button', [AdminHomeSettingController::class, 'toggleRegisterButton'])->name('toggle_register_button');
            Route::post('/units', [AdminHomeSettingController::class, 'storeUnit'])->name('units.store');
            Route::patch('/units/{id}', [AdminHomeSettingController::class, 'updateUnit'])->name('units.update');
            Route::post('/units/{id}/update-link', [AdminHomeSettingController::class, 'updateUnitLink'])->name('units.updateLink');
            Route::post('/units/{id}/whatsapp', [AdminHomeSettingController::class, 'updateUnitWhatsapp'])->name('units.updateWhatsapp');
            Route::delete('/units/{id}', [AdminHomeSettingController::class, 'destroyUnit'])->name('units.destroy');
            Route::post('/asramas', [AdminHomeSettingController::class, 'storeAsrama'])->name('asramas.store');
            Route::patch('/asramas/{id}', [AdminHomeSettingController::class, 'updateAsrama'])->name('asramas.update');
            Route::delete('/asramas/{id}', [AdminHomeSettingController::class, 'destroyAsrama'])->name('asramas.destroy');
            Route::post('/asramas/{id}/update-link', [AdminHomeSettingController::class, 'updateAsramaLink'])->name('asramas.updateLink');
            Route::post('/asramas/{id}/whatsapp', [AdminHomeSettingController::class, 'updateAsramaWhatsapp'])->name('asramas.updateWhatsapp');
        });



        /*
        |--------------------------------------------------------------------------
        | ANNOUNCEMENTS ADMIN
        |--------------------------------------------------------------------------
        */
        Route::prefix('pengumuman')->name('announcements.')->group(function () {
            Route::get('/', [AnnouncementController::class, 'adminIndex'])->name('index');
            Route::get('/create', [AnnouncementController::class, 'create'])->name('create');
            Route::post('/', [AnnouncementController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [AnnouncementController::class, 'edit'])->name('edit');
            Route::put('/{id}', [AnnouncementController::class, 'update'])->name('update');
            Route::delete('/{id}', [AnnouncementController::class, 'destroy'])->name('destroy');
            Route::patch('/{id}/toggle', [AnnouncementController::class, 'toggleStatus'])->name('toggle');
        });
    });
});
