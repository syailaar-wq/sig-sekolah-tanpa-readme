<?php
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PetaController;
use App\Http\Controllers\SekolahController;
use App\Http\Controllers\ProfilSekolahController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


// HALAMAN PUBLIK
Route::controller(PetaController::class)->group(function () {
    Route::get('/rute', 'rute')->name('peta.rute');
    Route::get('/wilayah', 'wilayah')->name('peta.wilayah');
    Route::get('/cek-alamat', 'alamat')->name('peta.alamat');
Route::get('/data/wilayah', 'geojsonWilayah')->name('peta.data.wilayah');
    Route::get('/klaster', 'klaster')->name('peta.klaster');
    Route::get('/', 'index')->name('peta.index');
    Route::get('/data/sekolah', 'geojson')->name('peta.data');
    Route::get('/pencarian', 'cari')->name('peta.cari');
    Route::get('/peta-panas', 'panas')->name('peta.panas');
});

// HALAMAN LOGIN
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');
});

// PENGGUNA YANG SUDAH LOGIN
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/dashboard', DashboardController::class)
        ->name('dashboard');

    // KHUSUS DINAS
    Route::middleware('role:dinas')
        ->prefix('dinas')
        ->name('dinas.')
        ->group(function () {
            Route::resource('sekolah', SekolahController::class)
                ->only(['index', 'create', 'store', 'destroy']);
        });

    // KHUSUS ADMIN: KELOLA PENGGUNA
    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::resource('users', UserController::class)
                ->except('show');
        });

    // DINAS DAN OPERATOR SEKOLAH
    Route::middleware('role:dinas,sekolah')->group(function () {

        Route::get('sekolah/{sekolah}/edit', [
            SekolahController::class,
            'edit'
        ])->name('sekolah.edit');

        Route::put('sekolah/{sekolah}', [
            SekolahController::class,
            'update'
        ])->name('sekolah.update');

        Route::get('sekolah/{sekolah}/profil', [
            ProfilSekolahController::class,
            'edit'
        ])->name('sekolah.profil.edit');

        Route::put('sekolah/{sekolah}/profil', [
            ProfilSekolahController::class,
            'update'
        ])->name('sekolah.profil.update');
    });
});
Route::get('/health', function () {
    try {
        DB::select('select 1');

        return response()->json([
            'status'   => 'ok',
            'database' => 'terhubung',
            'driver'   => DB::connection()->getDriverName(),
            'waktu'    => now()->toDateTimeString(),
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'status'   => 'error',
            'database' => 'gagal terhubung',
        ], 503);
    }
});