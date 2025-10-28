<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BukuController;
use App\Http\Controllers\Admin\PenerbitController;
use App\Http\Controllers\PengadaanController;

// Home - Halaman Utama dengan Pencarian
Route::get('/', [HomeController::class, 'index'])->name('home');

// Admin - Halaman Pengolahan Data
Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');

// Buku Management
Route::post('/admin/buku', [BukuController::class, 'store'])->name('admin.buku.store');
Route::put('/admin/buku/{id}', [BukuController::class, 'update'])->name('admin.buku.update');
Route::delete('/admin/buku/{id}', [BukuController::class, 'destroy'])->name('admin.buku.delete');

// Penerbit Management
Route::post('/admin/penerbit', [PenerbitController::class, 'store'])->name('admin.penerbit.store');
Route::put('/admin/penerbit/{id}', [PenerbitController::class, 'update'])->name('admin.penerbit.update');
Route::delete('/admin/penerbit/{id}', [PenerbitController::class, 'destroy'])->name('admin.penerbit.delete');

// Pengadaan - Laporan Kebutuhan Buku
Route::get('/pengadaan', [PengadaanController::class, 'index'])->name('pengadaan');

