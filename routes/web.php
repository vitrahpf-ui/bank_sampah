<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\HargaController;
use App\Http\Controllers\Admin\LaporanBulananController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Nasabah\BukuTabunganController;
use App\Http\Controllers\Nasabah\DashboardController as NasabahDashboardController;
use App\Http\Controllers\Nasabah\KalkulatorController;
use App\Http\Controllers\Nasabah\TarikSaldoController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Petugas\NotifikasiController as PetugasNotifikasiController;
use App\Http\Controllers\Nasabah\NotifikasiController as NasabahNotifikasiController;
use App\Http\Controllers\Petugas\PenarikanSaldoController;
use App\Http\Controllers\Petugas\SetoranController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// profile

Route::middleware(['auth'])->group(function () {
    Route::get('/profil', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profil', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// Route Halaman Admin (Dilindungi middleware isAdmin)
Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/admin', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/admin/pengguna', [PenggunaController::class, 'index'])->name('admin.pengguna');

    // ===== Harga sampah =====
    Route::get('/admin/harga', [HargaController::class, 'index'])->name('admin.harga.index');
    Route::get('/admin/harga/tambah', [HargaController::class, 'create'])->name('admin.harga.create');
    Route::post('/admin/harga', [HargaController::class, 'store'])->name('admin.harga.store');
    Route::get('/admin/harga/{jenisSampah}/ubah', [HargaController::class, 'edit'])->name('admin.harga.edit');
    Route::put('/admin/harga/{jenisSampah}', [HargaController::class, 'update'])->name('admin.harga.update');
    Route::patch('/admin/harga/{jenisSampah}/status', [HargaController::class, 'toggle'])->name('admin.harga.toggle');
    Route::delete('/admin/harga/{jenisSampah}', [HargaController::class, 'destroy'])->name('admin.harga.destroy');

    // ===== Petugas =====
    Route::get('/admin/pengguna/petugas/tambah', [PenggunaController::class, 'create'])->name('admin.petugas.create');
    Route::post('/admin/pengguna/petugas', [PenggunaController::class, 'store'])->name('admin.petugas.store');
    Route::patch('/pengguna/{user}/toggle', [PenggunaController::class, 'toggle'])
    ->name('admin.pengguna.toggle');

    // ====== Laporan Bulanan =====
    Route::get('/admin/laporan', [LaporanBulananController::class, 'index'])->name('admin.laporan.index');
    Route::get('/admin/laporan/pratinjau', [LaporanBulananController::class, 'pratinjau'])->name('admin.laporan.pratinjau');

});

// Route Halaman Petugas (Dilindungi middleware isPetugas)
Route::middleware(['auth', 'isPetugas'])->group(function () {
    Route::get('/petugas', [PetugasDashboardController::class, 'index'])->name('petugas.dashboard');

    Route::get('/petugas/setoran/tambah', [SetoranController::class, 'create'])->name('petugas.setoran.create');
    Route::post('/petugas/setoran', [SetoranController::class, 'store'])->name('petugas.setoran.store');
    Route::get('/petugas/setoran', [SetoranController::class, 'index'])->name('petugas.setoran.index');
    Route::delete('/petugas/setoran/{setoran}', [SetoranController::class, 'destroy'])->name('petugas.setoran.destroy');

    Route::get('/petugas/setoran/{setoran}/edit', [SetoranController::class, 'edit'])->name('petugas.setoran.edit');
    Route::put('/petugas/setoran/{setoran}', [SetoranController::class, 'update'])->name('petugas.setoran.update');
    Route::get('/petugas/setoran/{setoran}', [SetoranController::class, 'show'])->name('petugas.setoran.show');

    Route::get('/petugas/penarikan/', [PenarikanSaldoController::class, 'index'])->name('petugas.penarikan.index');
    Route::get('/petugas/penarikan/{penarikan}/setujui', [PenarikanSaldoController::class, 'formSetujui'])->name('petugas.penarikan.form_setujui');
    Route::post('petugas/penarikan/{penarikan}/setujui', [PenarikanSaldoController::class, 'setujui'])
        ->name('petugas.penarikan.setujui');
    Route::post('/petugas/penarikan/{penarikan}/tolak', [PenarikanSaldoController::class, 'tolak'])
        ->name('petugas.penarikan.tolak');

    Route::get('/petugas/notifikasi', [PetugasNotifikasiController::class, 'index'])->name('petugas.notifikasi');
    Route::get('/petugas/{id}/buka', [PetugasNotifikasiController::class, 'buka'])->name('petugas.notifikasi.buka');
    Route::post('/petugas/baca_semua', [PetugasNotifikasiController::class, 'bacaSemua'])->name('petugas.notifikasi.baca_semua');

});

// Route Halaman Nasabah (Dilindungi middleware isNasabah)
// Route Khusus Nasabah
Route::middleware(['auth', 'isNasabah'])->prefix('nasabah')->name('nasabah.')->group(function () {
    // Jalur utama /nasabah dan /nasabah/dashboard sama-sama mengarah ke method dashboard()
    Route::get('/dashboard', [NasabahDashboardController::class, 'index'])->name('dashboard');
    Route::get('/kalkulator', [KalkulatorController::class, 'index'])->name('kalkulator');
    Route::get('/tarik_saldo', [TarikSaldoController::class, 'index'])->name('tarik_saldo');
    Route::post('/tarik_saldo', [TarikSaldoController::class, 'store'])->name('tarik_saldo.store');
    Route::get('/tabungan', [BukuTabunganController::class, 'index'])->name('buku_tabungan');
    Route::get('/tabungan/{setoran}', [BukuTabunganController::class, 'show'])->name('buku_tabungan.show');
    Route::get('/tabungan/penarikan/{penarikan}', [BukuTabunganController::class, 'showPenarikan'])->name('buku_tabungan.penarikan.show');
    

    Route::get('/notifikasi', [NasabahNotifikasiController::class, 'index'])->name('notifikasi');
    Route::get('/{id}/buka', [NasabahNotifikasiController::class, 'buka'])->name('notifikasi.buka');
    Route::post('/baca_semua', [NasabahNotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca_semua');



});



// kelola pengguna


// akses di batasi
Route::get('/akun-dinonaktifkan', function () {
    return view('error.nonaktif');
})->name('akun.dinonaktifkan');