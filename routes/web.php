<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Pengguna\Form as PenggunaForm;
use App\Livewire\Pengguna\Index as PenggunaIndex;
use App\Livewire\Pengaturan\Desa as ProfilDesaPage;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

Route::middleware(['auth', 'verified', 'role:admin'])
    ->prefix('pengguna')->name('pengguna.')
    ->group(function () {
        Route::get('/', PenggunaIndex::class)->name('index');
        Route::get('/tambah', PenggunaForm::class)->name('tambah');
        Route::get('/{user}/ubah', PenggunaForm::class)->name('ubah');
    });

Route::middleware(['auth', 'verified'])
    ->get('/pengaturan/desa', ProfilDesaPage::class)
    ->name('pengaturan.desa');



require __DIR__.'/settings.php';
