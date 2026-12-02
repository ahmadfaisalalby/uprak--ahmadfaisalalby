
<?php

use App\Http\Controllers\AdminAbsensiController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminGuruController;
use App\Http\Controllers\AdminKelasController;
use App\Http\Controllers\AdminSiswaController;
use App\Http\Controllers\AttendanceScanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\OrangTuaController;
use App\Http\Controllers\SesiMapelController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| ROUTE PUBLIK
|--------------------------------------------------------------------------
*/

// Halaman login
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::get('/login/siswa', [AuthController::class, 'showStudentLogin'])
    ->name('login.siswa');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.process');

/*
|--------------------------------------------------------------------------
| ROUTE PENGGUNA YANG SUDAH LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/perizinan/lampiran/{leaveAttachment}', [LeaveRequestController::class, 'attachment'])
        ->name('perizinan.attachment');

    Route::get('/absensi/mapel', [AttendanceScanController::class, 'subjectPage'])
        ->name('absensi.mapel');
    Route::post('/absensi/mapel', [AttendanceScanController::class, 'saveSubject'])
        ->middleware('throttle:20,1')
        ->name('absensi.mapel.store');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/siswa/{siswa}/rekam-wajah', [AttendanceScanController::class, 'enroll'])
        ->name('siswa.face-enroll');
    Route::post('/siswa/{siswa}/rekam-wajah', [AttendanceScanController::class, 'storeEnrollment'])
        ->name('siswa.face-enroll.store');
    Route::get('/sesi-mapel', [SesiMapelController::class, 'index'])
        ->name('sesi-mapel.index');
    Route::post('/sesi-mapel', [SesiMapelController::class, 'store'])
        ->name('sesi-mapel.store');
    Route::delete('/sesi-mapel/{sesiAbsensi}', [SesiMapelController::class, 'close'])
        ->name('sesi-mapel.close');

    /*
    |--------------------------------------------------------------------------
    | ROUTE ADMIN
    |--------------------------------------------------------------------------
    */

    Route::prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::get('/dashboard', [AdminController::class, 'dashboard'])
                ->name('dashboard');

            Route::get('/absensi-wajah', [AdminController::class, 'faceAttendance'])
                ->name('face-attendance');
            Route::get('/absensi-wajah/pemindaian', [AttendanceScanController::class, 'adminFaceAttendance'])
                ->name('absensi-wajah.scan');
            Route::post('/absensi-wajah/pemindaian', [AttendanceScanController::class, 'saveAdminDaily'])
                ->name('absensi-wajah.store');

            Route::get('/siswa/template-impor', [AdminSiswaController::class, 'importTemplate'])
                ->name('siswa.import-template');
            Route::post('/siswa/impor', [AdminSiswaController::class, 'import'])
                ->name('siswa.import');
            Route::get('/siswa/{siswa}/foto-wajah', [AdminSiswaController::class, 'facePhoto'])
                ->name('siswa.face-photo');

            Route::get('/pengaturan', [SettingsController::class, 'admin'])
                ->name('settings.index');
            Route::put('/pengaturan/jadwal-absensi', [SettingsController::class, 'updateSchedule'])
                ->name('settings.schedule.update');
            Route::post('/pengaturan/hari-libur', [SettingsController::class, 'storeHoliday'])
                ->name('settings.holidays.store');
            Route::put('/pengaturan/hari-libur-akhir-pekan', [SettingsController::class, 'updateWeekendHolidays'])
                ->name('settings.holidays.weekends.update');
            Route::put('/pengaturan/hari-libur/{holiday}', [SettingsController::class, 'updateHoliday'])
                ->name('settings.holidays.update');
            Route::delete('/pengaturan/hari-libur/{holiday}', [SettingsController::class, 'destroyHoliday'])
                ->name('settings.holidays.destroy');
            Route::put('/pengaturan/password', [SettingsController::class, 'updateAdminPassword'])
                ->name('settings.password.update');

            Route::resource('siswa', AdminSiswaController::class)
                ->except(['show']);

            Route::resource('guru', AdminGuruController::class)
                ->except(['show']);

            Route::resource('kelas', AdminKelasController::class)
                ->parameters(['kelas' => 'kelas'])
                ->except(['show']);

            Route::get('/absensi', [AdminAbsensiController::class, 'index'])
                ->name('absensi.index');

            Route::get('/perizinan', [LeaveRequestController::class, 'index'])
                ->name('perizinan.index');
            Route::post('/perizinan/{leaveRequest}/verifikasi', [LeaveRequestController::class, 'review'])
                ->name('perizinan.review');
            Route::post('/perizinan/{leaveRequest}/cek-fasilitas', [LeaveRequestController::class, 'checkFacility'])
                ->middleware('throttle:10,1')
                ->name('perizinan.facility-check');

            Route::get('/absensi-harian', [AdminAbsensiController::class, 'dailyIndex'])
                ->name('absensi.daily');
            Route::get('/absensi-harian/export', [AdminAbsensiController::class, 'dailyExport'])
                ->name('absensi.daily.export');
            Route::get('/absensi-harian/cetak', [AdminAbsensiController::class, 'dailyPrint'])
                ->name('absensi.daily.print');
            Route::patch('/absensi-harian/{siswa}/status', [AdminAbsensiController::class, 'updateDailyStatus'])
                ->name('absensi.daily.status');

            Route::get('/absensi/{absensi}', [AdminAbsensiController::class, 'show'])
                ->name('absensi.show');

        });

    /*
    |--------------------------------------------------------------------------
    | ROUTE GURU
    |--------------------------------------------------------------------------
    */

    Route::prefix('guru')
        ->name('guru.')
        ->group(function () {

            Route::get('/absensi-wajah/pemindaian', [AttendanceScanController::class, 'teacherFaceAttendance'])
                ->name('absensi-wajah.scan');
            Route::post('/absensi-wajah/pemindaian', [AttendanceScanController::class, 'saveTeacherDaily'])
                ->name('absensi-wajah.store');

            Route::get('/dashboard', [GuruController::class, 'dashboard'])
                ->name('dashboard');

            Route::get('/absensi-wajah', [GuruController::class, 'faceAttendance'])
                ->name('face-attendance');
            Route::get('/pendaftaran-wajah', [GuruController::class, 'faceEnrollment'])
                ->name('face-enrollment');
            Route::get('/laporan-absensi-mapel', [GuruController::class, 'laporanAbsensiMapel'])
                ->name('laporan-absensi-mapel.index');
            Route::get('/laporan-absensi-mapel/{sesiAbsensi}', [GuruController::class, 'detailLaporanAbsensiMapel'])
                ->name('laporan-absensi-mapel.detail');

            Route::get('/pengaturan', [SettingsController::class, 'teacher'])
                ->name('settings.index');

            Route::get('/verifikasi', [GuruController::class, 'verifikasi'])
                ->name('verifikasi.index');

            Route::get('/verifikasi/{id}', [GuruController::class, 'detailVerifikasi'])
                ->name('verifikasi.detail');

            Route::post('/verifikasi/{id}', [GuruController::class, 'prosesVerifikasi'])
                ->name('verifikasi.proses');

            Route::get('/perizinan', [LeaveRequestController::class, 'index'])
                ->name('perizinan.index');
            Route::post('/perizinan/{leaveRequest}/verifikasi', [LeaveRequestController::class, 'review'])
                ->name('perizinan.review');
            Route::post('/perizinan/{leaveRequest}/cek-fasilitas', [LeaveRequestController::class, 'checkFacility'])
                ->middleware('throttle:10,1')
                ->name('perizinan.facility-check');

        });

    Route::prefix('orang-tua')
        ->name('orangtua.')
        ->group(function () {
            Route::get('/dashboard', [OrangTuaController::class, 'dashboard'])
                ->name('dashboard');
            Route::get('/absensi', [OrangTuaController::class, 'attendanceHistory'])
                ->name('absensi.index');
            Route::get('/perizinan', [OrangTuaController::class, 'leaveHistory'])
                ->name('perizinan.index');
            Route::post('/perizinan', [LeaveRequestController::class, 'store'])
                ->middleware('throttle:5,1')
                ->name('perizinan.store');
        });

    /*
    |--------------------------------------------------------------------------
    | ROUTE SISWA
    |--------------------------------------------------------------------------
    */

    Route::prefix('siswa')
        ->name('siswa.')
        ->group(function () {

            // Dashboard siswa
            Route::get('/dashboard', [SiswaController::class, 'dashboard'])
                ->name('dashboard');

            // Riwayat absensi
            Route::get('/riwayat-absensi', [SiswaController::class, 'riwayat'])
                ->name('riwayat');

        });

    /*
    |--------------------------------------------------------------------------
    | GANTI PASSWORD SISWA
    |--------------------------------------------------------------------------
    */

    Route::get('/ganti-password', [AuthController::class, 'showChangePassword'])
        ->name('password.change');

    Route::put('/ganti-password', [AuthController::class, 'changePassword'])
        ->name('password.update');

});
