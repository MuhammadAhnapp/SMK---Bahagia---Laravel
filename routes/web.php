<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PpdbController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/profil', [PageController::class, 'profile'])->name('profile');
Route::get('/jurusan', [PageController::class, 'majors'])->name('majors');
Route::get('/fasilitas', [PageController::class, 'facilities'])->name('facilities');
Route::get('/kegiatan', [PageController::class, 'activities'])->name('activities');

Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{news:slug}', [NewsController::class, 'show'])->name('news.show');

Route::get('/kontak', [ContactController::class, 'index'])->name('contact');
Route::post('/kontak', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');

Route::get('/ppdb', [PpdbController::class, 'index'])->name('ppdb');
Route::post('/ppdb', [PpdbController::class, 'store'])->middleware('throttle:10,1')->name('ppdb.store');
Route::get('/ppdb/status', [PpdbController::class, 'status'])->name('ppdb.status');
Route::post('/ppdb/status', [PpdbController::class, 'checkStatus'])->middleware('throttle:10,1')->name('ppdb.status.check');
Route::get('/ppdb/bukti/{token}', [PpdbController::class, 'receipt'])->name('ppdb.receipt');
Route::get('/ppdb/bukti/{token}/foto', [PpdbController::class, 'photo'])->name('ppdb.photo');

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/
// Nama route "login" wajib ada: dipakai Laravel untuk mengarahkan tamu yang belum login
Route::get('/admin/login', [Admin\AuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [Admin\AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');
Route::post('/admin/logout', [Admin\AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // Hapus foto saja (data tetap ada)
    Route::delete('foto/{resource}/{id}/{field}', [Admin\ImageController::class, 'destroy'])
        ->whereIn('resource', ['majors', 'facilities', 'news', 'staff'])->whereNumber('id')->name('image.destroy');

    // Konten website (CRUD)
    Route::resource('sliders', Admin\SliderController::class)->except('show');
    Route::resource('majors', Admin\MajorController::class)->except('show');
    Route::resource('facilities', Admin\FacilityController::class)->except('show');
    Route::resource('activities', Admin\ActivityController::class)->except('show');
    Route::resource('gallery', Admin\GalleryController::class)->except('show');
    Route::resource('news', Admin\NewsController::class)->except('show');
    Route::resource('staff', Admin\StaffController::class)->except('show');

    // PPDB
    Route::resource('waves', Admin\WaveController::class)->except('show');
    Route::get('pendaftar', [Admin\RegistrationController::class, 'index'])->name('registrations.index');
    Route::get('pendaftar/export', [Admin\RegistrationController::class, 'export'])->name('registrations.export');
    Route::get('pendaftar/dokumen/{document}', [Admin\RegistrationController::class, 'document'])->name('registrations.document');
    Route::get('pendaftar/{registration}', [Admin\RegistrationController::class, 'show'])->name('registrations.show');
    Route::put('pendaftar/{registration}', [Admin\RegistrationController::class, 'update'])->name('registrations.update');
    Route::delete('pendaftar/{registration}', [Admin\RegistrationController::class, 'destroy'])->name('registrations.destroy');

    // Pesan masuk dari formulir kontak
    Route::get('pesan', [Admin\MessageController::class, 'index'])->name('messages.index');
    Route::get('pesan/{message}', [Admin\MessageController::class, 'show'])->name('messages.show');
    Route::delete('pesan/{message}', [Admin\MessageController::class, 'destroy'])->name('messages.destroy');

    // Pengaturan situs & akun
    Route::get('pengaturan', [Admin\SettingController::class, 'edit'])->name('settings.edit');
    Route::put('pengaturan', [Admin\SettingController::class, 'update'])->name('settings.update');
    Route::delete('pengaturan/foto/{key}', [Admin\SettingController::class, 'removeImage'])->name('settings.image.destroy');
    Route::get('akun', [Admin\AccountController::class, 'edit'])->name('account.edit');
    Route::put('akun', [Admin\AccountController::class, 'update'])->name('account.update');
});
