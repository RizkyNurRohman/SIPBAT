<?php
// ============================================================
// TEMPEL SELURUH ISI FILE INI (tanpa tag <?php ini) ke BAGIAN BAWAH routes/web.php
// Route lama TIDAK dihapus. Semua route baru memakai prefix /apotek.
// ============================================================

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LabelController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\OpnameController;
use App\Http\Controllers\ScanObatController;
use App\Http\Controllers\TransaksiStokController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {

    // QR dari HP -> (login dulu bila perlu) -> halaman detail obat
    Route::get('/obat/scan/{token}', [ScanObatController::class, 'token'])->name('obat.scan');

    Route::prefix('apotek')->name('ap.')->group(function () {

        // ---- Semua role ----
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/data-dashboard', [DashboardController::class, 'data'])->name('dashboard.data');
        Route::get('/obat', [ObatController::class, 'index'])->name('obat.index');
        Route::get('/scan-obat', [ScanObatController::class, 'halaman'])->name('scan');
        Route::get('/cari-kode', [ScanObatController::class, 'cari'])->name('cari');
        Route::get('/mutasi', [TransaksiStokController::class, 'riwayat'])->name('mutasi');
        Route::get('/label', [LabelController::class, 'index'])->name('label.index');
        Route::get('/label/cetak', [LabelController::class, 'cetak'])->name('label.cetak');
        Route::get('/label/pdf', [LabelController::class, 'pdf'])->name('label.pdf');
        Route::get('/opname', [OpnameController::class, 'index'])->name('opname.index');

        // ---- Admin & Petugas ----
        Route::middleware('role:admin,petugas')->group(function () {
            Route::get('/obat/tambah', [ObatController::class, 'create'])->name('obat.create');
            Route::post('/obat', [ObatController::class, 'store'])->name('obat.store');
            Route::get('/obat/{obat}/edit', [ObatController::class, 'edit'])->name('obat.edit');
            Route::put('/obat/{obat}', [ObatController::class, 'update'])->name('obat.update');

            Route::get('/stok-masuk', [TransaksiStokController::class, 'formMasuk'])->name('stok.masuk');
            Route::post('/stok-masuk', [TransaksiStokController::class, 'simpanMasuk'])->name('stok.masuk.simpan');
            Route::get('/stok-keluar', [TransaksiStokController::class, 'formKeluar'])->name('stok.keluar');
            Route::post('/stok-keluar', [TransaksiStokController::class, 'simpanKeluar'])->name('stok.keluar.simpan');
            Route::get('/batch/{obat}', [TransaksiStokController::class, 'batch'])->name('batch');

            Route::post('/opname', [OpnameController::class, 'mulai'])->name('opname.mulai');
            Route::patch('/opname/detail/{detail}', [OpnameController::class, 'isi'])->name('opname.isi');
            Route::delete('/opname/{opname}', [OpnameController::class, 'batal'])->name('opname.batal');
        });

        // ---- Admin & Kepala ----
        Route::middleware('role:admin,kepala')->group(function () {
            Route::post('/opname/{opname}/selesai', [OpnameController::class, 'selesai'])->name('opname.selesai');
            Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
            Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');
            Route::get('/laporan/excel', [LaporanController::class, 'excel'])->name('laporan.excel');
        });

        // ---- Admin ----
        Route::middleware('role:admin')->group(function () {
            Route::delete('/obat/{obat}', [ObatController::class, 'destroy'])->name('obat.destroy');
            Route::post('/obat/{obat}/pulihkan', [ObatController::class, 'pulihkan'])->name('obat.pulihkan');
            Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
            Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
            Route::put('/kategori/{kategori}', [KategoriController::class, 'update'])->name('kategori.update');
            Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy'])->name('kategori.destroy');
            Route::resource('pengguna', UserController::class)->except('show')->parameters(['pengguna' => 'user']);
        });

        // Route dengan parameter diletakkan terakhir agar tidak menabrak /obat/tambah
        Route::get('/obat/{obat}', [ObatController::class, 'show'])->name('obat.show');
        Route::get('/opname/{opname}', [OpnameController::class, 'show'])->name('opname.show');
        Route::get('/opname/{opname}/cetak', [OpnameController::class, 'cetak'])->name('opname.cetak');
    });
});
