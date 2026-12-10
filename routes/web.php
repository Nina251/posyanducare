<?php

use App\Http\Controllers\Account\ProfileController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Kader;
use App\Http\Controllers\Public;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Situs publik — tanpa login (FR-PUB-*)
|--------------------------------------------------------------------------
*/
Route::name('public.')->group(function () {
    Route::get('/', Public\HomeController::class)->name('home');
    Route::get('/posyandu', [Public\PosyanduController::class, 'index'])->name('posyandu.index');
    Route::get('/posyandu/{slug}', [Public\PosyanduController::class, 'show'])->name('posyandu.show');
    Route::get('/jadwal', [Public\ScheduleController::class, 'index'])->name('jadwal.index');
    Route::get('/layanan', Public\ServiceController::class)->name('layanan.index');
    Route::get('/edukasi', [Public\ArticleController::class, 'index'])->name('artikel.index');
    Route::get('/edukasi/{slug}', [Public\ArticleController::class, 'show'])->name('artikel.show');
    Route::get('/checklist', Public\ChecklistController::class)->name('checklist');
});

/*
|--------------------------------------------------------------------------
| Autentikasi — tidak ada registrasi publik (FR-AUTH-010)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Akun sendiri — Admin & Kader
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active'])->prefix('akun')->name('account.')->group(function () {
    Route::get('/', [ProfileController::class, 'edit'])->name('edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password');
});

/*
|--------------------------------------------------------------------------
| Panel Admin — akses global
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');
    Route::resource('posyandu', Admin\PosyanduController::class);
    Route::resource('kader', Admin\KaderController::class);
    Route::resource('jadwal', Admin\ScheduleController::class)->parameters(['jadwal' => 'schedule']);
    Route::resource('layanan', Admin\ServiceController::class)->parameters(['layanan' => 'service']);
    Route::resource('artikel', Admin\ArticleController::class)->parameters(['artikel' => 'article']);
    Route::patch('artikel/{article}/terbitkan', [Admin\ArticleController::class, 'publish'])->name('artikel.publish');
    Route::patch('artikel/{article}/draf', [Admin\ArticleController::class, 'unpublish'])->name('artikel.unpublish');
});

/*
|--------------------------------------------------------------------------
| Panel Kader — hanya Posyandu sendiri, tanpa aksi hapus (BR-007)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active', 'role:kader'])->prefix('kader')->name('kader.')->group(function () {
    Route::get('/', Kader\DashboardController::class)->name('dashboard');
    Route::resource('jadwal', Kader\ScheduleController::class)->parameters(['jadwal' => 'schedule'])->except('destroy');
    Route::resource('layanan', Kader\ServiceController::class)->parameters(['layanan' => 'service'])->except('destroy');
});
