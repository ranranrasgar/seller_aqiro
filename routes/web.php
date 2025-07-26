<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\PelaporanController;
use App\Http\Controllers\RekapKehadiranController;

/**
 * Utility route for creating storage symlink
 */
Route::get('/link', function () {
    Artisan::call('storage:link');
    return 'Storage linked successfully.';
});

/**
 * Default redirect to login
 */
Route::get('/', function () {
    return redirect()->route('login');
});

/**
 * Authenticated Routes
 */
// Route::middleware(['auth', 'verified'])->group(function () { ini kalau ada verifikasi email
// lalu hapus  MustVerifyEmail  di app/Models/User.php

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    // Halaman Bantuan
    Route::get('/bantuan', function () {
        return view('pages.help');
    })->name('bantuan');

    /**
     * Pelaporan (Pengaduan) Routes
     */

    Route::prefix('pelaporan')->name('pelaporan.')->group(function () {
        // di atas agar tidak bentrok karena ada di halaman yg sama
        Route::delete('/foto/{id}', [PelaporanController::class, 'hapusFoto'])->name('foto.destroy');

        Route::get('/', [PelaporanController::class, 'index'])->name('index');
        Route::get('/search', [PelaporanController::class, 'search'])->name('search');
        Route::get('/create', [PelaporanController::class, 'create'])->name('create');
        Route::post('/', [PelaporanController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [PelaporanController::class, 'edit'])->name('edit');
        Route::delete('/{id}', [PelaporanController::class, 'destroy'])->name('destroy');
        Route::put('/{id}', [PelaporanController::class, 'update'])->name('update');
        Route::get('/export', [PelaporanController::class, 'exportAll'])->name('export.all');
        Route::get('/{id}', [PelaporanController::class, 'show'])->name('show');
    });

    /**
     * Absensi Routes
     */

    Route::prefix('absensi')->name('absensi.')->group(function () {
        Route::get('/', [AbsensiController::class, 'index'])->name('index');          // Tampilkan semua data absensi
        Route::get('/create', [AbsensiController::class, 'create'])->name('create');  // Form tambah absensi
        Route::post('/', [AbsensiController::class, 'store'])->name('store');         // Simpan data absensi baru
        Route::get('/{id}/edit', [AbsensiController::class, 'edit'])->name('edit');   // Form edit data absensi
        Route::put('/{id}', [AbsensiController::class, 'update'])->name('update');    // Update data absensi
        Route::delete('/{id}', [AbsensiController::class, 'destroy'])->name('destroy'); // Hapus data absensi
        Route::post('/masuk', [AbsensiController::class, 'absenMasuk'])->name('masuk');
        Route::post('/keluar', [AbsensiController::class, 'absenKeluar'])->name('keluar');
        // cetak
        Route::get('/kehadiran/{karyawan}/export', [AbsensiController::class, 'exportRekap'])->name('rekap.export');
        Route::get('/detail/{karyawan}/export', [AbsensiController::class, 'exportDetail'])->name('detail.export');
        Route::get('/detail/{karyawan}/print', [AbsensiController::class, 'print'])->name('detail.print');
        Route::get('/absensi/export', [AbsensiController::class, 'exportAll'])->name('export.all');
    });

    Route::prefix('karyawan')->name('karyawan.')->group(function () {
        Route::get('/karyawan/export-pdf', [KaryawanController::class, 'exportPdf'])->name('export-pdf');
        Route::get('/penggajian/slip-gaji', [KaryawanController::class, 'slipGaji'])->name('penggajian.index');
        Route::get('/karyawan/edit', [KaryawanController::class, 'edit'])->name('edit');
        Route::put('/karyawan/update', [KaryawanController::class, 'update'])->name('update');

        // Route::get('/profile/karyawan', [KaryawanController::class, 'edit'])->name('profile.karyawan.edit');
        // Route::put('/profile/karyawan', [KaryawanController::class, 'update'])->name('profile.karyawan.update');
    });


    /**
     * Profile Management
     */
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });
});

require __DIR__ . '/auth.php';
