<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\BahanController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\UkuranController;
use App\Http\Controllers\PeminjamController;
use App\Http\Controllers\PraktikumController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LaporanAlatController;
use App\Http\Controllers\LaporanBahanController;
use App\Http\Controllers\FormPeminjamanController;
use App\Http\Controllers\AlatRusakController;

// ==========================================
// 1. HALAMAN PUBLIK (TANPA LOGIN)
// ==========================================

Route::get('/', function () {
    if (auth()->check()) {
        return redirect('/admin/dashboard');
    }
    return redirect('/login');
});

// Form Peminjam (Bebas diakses mahasiswa/dosen)
Route::get('/peminjam/form', [FormPeminjamanController::class, 'formPeminjam'])->name('peminjam.form');
Route::post('/peminjam/form', [FormPeminjamanController::class, 'storeFormPeminjam'])->name('peminjam.form.store');

// Invoice & Cek Order (Public)
Route::get('/invoice/{kode_invoice}', [InvoiceController::class, 'show'])->name('peminjam.invoice.show');
Route::post('/invoice/proses', [InvoiceController::class, 'proses'])->name('peminjam.invoice.proses');

Route::get('/cek-order', [InvoiceController::class, 'cekOrder'])->name('peminjam.cek-order');
Route::post('/cek-order/proses', [InvoiceController::class, 'prosesCekOrder'])->name('peminjam.cek-order.proses');


// ==========================================
// 2. AREA ADMIN (WAJIB LOGIN)
// ==========================================
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // ===== DASHBOARD =====
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/notifications/check', [PengajuanController::class, 'checkNotifications'])->name('notifications.check');

    // ===== MASTER DATA =====
    // Alat
    Route::get('/alat',            [AlatController::class, 'index'])->name('alat');
    Route::get('/alat/create',     [AlatController::class, 'create'])->name('alat.create');
    Route::post('/alat',           [AlatController::class, 'store'])->name('alat.store');
    Route::get('/alat/{id}/edit',  [AlatController::class, 'edit'])->name('alat.edit');
    Route::put('/alat/{id}',       [AlatController::class, 'update'])->name('alat.update');
    Route::delete('/alat/{id}',    [AlatController::class, 'destroy'])->name('alat.destroy');

    // Bahan
    Route::get('/bahan',            [BahanController::class, 'index'])->name('bahan');
    Route::get('/bahan/create',     [BahanController::class, 'create'])->name('bahan.create');
    Route::post('/bahan',           [BahanController::class, 'store'])->name('bahan.store');
    Route::get('/bahan/{id}/edit',  [BahanController::class, 'edit'])->name('bahan.edit');
    Route::put('/bahan/{id}',       [BahanController::class, 'update'])->name('bahan.update');
    Route::delete('/bahan/{id}',    [BahanController::class, 'destroy'])->name('bahan.destroy');

    // Kategori
    Route::get('/kategori',            [KategoriController::class, 'index'])->name('kategori');
    Route::get('/kategori/create',     [KategoriController::class, 'create'])->name('kategori.create');
    Route::post('/kategori',           [KategoriController::class, 'store'])->name('kategori.store');
    Route::get('/kategori/{id}/edit',  [KategoriController::class, 'edit'])->name('kategori.edit');
    Route::put('/kategori/{id}',       [KategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{id}',    [KategoriController::class, 'destroy'])->name('kategori.destroy');

    // Satuan
    Route::get('/satuan',            [SatuanController::class, 'index'])->name('satuan');
    Route::get('/satuan/create',     [SatuanController::class, 'create'])->name('satuan.create');
    Route::post('/satuan',           [SatuanController::class, 'store'])->name('satuan.store');
    Route::get('/satuan/{id}/edit',  [SatuanController::class, 'edit'])->name('satuan.edit');
    Route::put('/satuan/{id}',       [SatuanController::class, 'update'])->name('satuan.update');
    Route::delete('/satuan/{id}',    [SatuanController::class, 'destroy'])->name('satuan.destroy');

    // Ukuran
    Route::get('/ukuran',            [UkuranController::class, 'index'])->name('ukuran');
    Route::get('/ukuran/create',     [UkuranController::class, 'create'])->name('ukuran.create');
    Route::post('/ukuran',           [UkuranController::class, 'store'])->name('ukuran.store');
    Route::get('/ukuran/{id}/edit',  [UkuranController::class, 'edit'])->name('ukuran.edit');
    Route::put('/ukuran/{id}',       [UkuranController::class, 'update'])->name('ukuran.update');
    Route::delete('/ukuran/{id}',    [UkuranController::class, 'destroy'])->name('ukuran.destroy');

    // Peminjam
    Route::get('/peminjam',            [PeminjamController::class, 'index'])->name('peminjam');
    Route::get('/peminjam/create',     [PeminjamController::class, 'create'])->name('peminjam.create');
    Route::post('/peminjam',           [PeminjamController::class, 'store'])->name('peminjam.store');
    Route::get('/peminjam/{id}/edit',  [PeminjamController::class, 'edit'])->name('peminjam.edit');
    Route::put('/peminjam/{id}',       [PeminjamController::class, 'update'])->name('peminjam.update');
    Route::delete('/peminjam/{id}',    [PeminjamController::class, 'destroy'])->name('peminjam.destroy');

    // Praktikum
    Route::get('/praktikum',            [PraktikumController::class, 'index'])->name('praktikum');
    Route::get('/praktikum/create',     [PraktikumController::class, 'create'])->name('praktikum.create');
    Route::post('/praktikum',           [PraktikumController::class, 'store'])->name('praktikum.store');
    Route::get('/praktikum/{id}/edit',  [PraktikumController::class, 'edit'])->name('praktikum.edit');
    Route::put('/praktikum/{id}',       [PraktikumController::class, 'update'])->name('praktikum.update');
    Route::delete('/praktikum/{id}',    [PraktikumController::class, 'destroy'])->name('praktikum.destroy');

    // Import Data
    Route::prefix('import')->name('import.')->group(function () {
        Route::get('/',                [ImportController::class, 'index'])->name('index');
        Route::get('/template/{tipe}', [ImportController::class, 'template'])->name('template');
        Route::post('/preview/{tipe}', [ImportController::class, 'preview'])->name('preview');
        Route::post('/store/{tipe}',   [ImportController::class, 'store'])->name('store');
        Route::post('/cancel/{tipe}',  [ImportController::class, 'cancel'])->name('cancel');
        Route::get('/errors/{tipe}',   [ImportController::class, 'errorReport'])->name('errorReport');
    });

    // ===== TRANSAKSI: PENGAJUAN =====
    Route::get('/pengajuan', [PengajuanController::class, 'index'])->name('pengajuan');

    // Aksi edit jumlah (per item)
    Route::post('/pengajuan/{id}/update-jumlah', [PengajuanController::class, 'updateJumlah'])->name('pengajuan.update-jumlah');

    // Aksi PER-ITEM (Setujui / Tolak per baris alat & bahan)
    Route::post('/pengajuan/alat/{id}/setujui',  [PengajuanController::class, 'setujuiItemAlat'])->name('pengajuan.alat.setujui');
    Route::post('/pengajuan/alat/{id}/tolak',    [PengajuanController::class, 'tolakItemAlat'])->name('pengajuan.alat.tolak');
    Route::post('/pengajuan/bahan/{id}/setujui', [PengajuanController::class, 'setujuiItemBahan'])->name('pengajuan.bahan.setujui');
    Route::post('/pengajuan/bahan/{id}/tolak',   [PengajuanController::class, 'tolakItemBahan'])->name('pengajuan.bahan.tolak');

    // Aksi usulan perubahan & pengembalian
    Route::post('/pengajuan/proses-usulan',     [PengajuanController::class, 'prosesUsulan'])->name('pengajuan.proses-usulan');
    Route::post('/pengajuan/alat/{id}/kembali', [PengajuanController::class, 'terimaKembali'])->name('pengajuan.alat.kembali');

    Route::post('/pengajuan/alat/{id}/hapus', [PengajuanController::class, 'hapusItemAlat'])
        ->name('pengajuan.alat.hapus');

    Route::post('/pengajuan/bahan/{id}/hapus', [PengajuanController::class, 'hapusItemBahan'])
        ->name('pengajuan.bahan.hapus');
    // ===== TRANSAKSI: KELOLA INVOICE (READ ONLY) =====
    Route::get('/invoice', [InvoiceController::class, 'indexAdmin'])->name('invoice.index');
    Route::get('/invoice/{id}/detail', [InvoiceController::class, 'showAdmin'])->name('invoice.show');

    // ===== TRANSAKSI: ALAT RUSAK & GANTI RUGI =====
    Route::get('/alat-rusak', [AlatRusakController::class, 'index'])->name('alat-rusak');
    Route::post('/alat-rusak/{id}/ganti', [AlatRusakController::class, 'ganti'])->name('alat-rusak.ganti');

    Route::post('/alat-rusak/{id}/update-perusak', [AlatRusakController::class, 'updatePerusak'])->name('alat-rusak.update-perusak');

    // ===== LAPORAN =====
    Route::get('/laporan/alat', [LaporanAlatController::class, 'index'])->name('laporan.alat');
    Route::get('/laporan/alat/export', [LaporanAlatController::class, 'export'])->name('laporan.alat.export');

    Route::get('/laporan/bahan', [LaporanBahanController::class, 'index'])->name('laporan.bahan');
    Route::get('/laporan/bahan/export', [LaporanBahanController::class, 'export'])->name('laporan.bahan.export');
});
