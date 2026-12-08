
<?php

use Illuminate\Support\Facades\Route;
use App\Models\Artikel;

use App\Http\Controllers\MenuController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ArtikelController as PublicArtikelController;
use App\Http\Controllers\GaleriController as PublicGaleriController;
use App\Http\Controllers\ProfilPerusahaanController as PublicProfilPerusahaanController;

use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ArtikelController;
use App\Http\Controllers\Admin\GaleriController as AdminGaleriController;
use App\Http\Controllers\Admin\ProfilPerusahaanController;


// ==========================================
// HALAMAN PUBLIC
// ==========================================

// HOME
Route::get('/', function () {
    $artikels = Artikel::where('status', 1)
        ->latest()
        ->take(3)
        ->get();

    return view('home', compact('artikels'));
})->name('home');


// PROFILE
Route::get('/profile', [PublicProfilPerusahaanController::class, 'index'])
    ->name('profile');


// CONTACT
Route::view('/contact', 'contact')
    ->name('contact');


// ==========================================
// MENU PUBLIC
// ==========================================

Route::get('/menus', [MenuController::class, 'index'])
    ->name('menus.index');

Route::get('/menus/{menu}', [MenuController::class, 'show'])
    ->name('menus.show');


// ==========================================
// ARTIKEL PUBLIC
// ==========================================

Route::get('/artikel', [PublicArtikelController::class, 'index'])
    ->name('artikels.index');

Route::get('/artikel/{slug}', [PublicArtikelController::class, 'show'])
    ->name('artikels.show');


// ==========================================
// GALERI PUBLIC
// ==========================================

Route::get('/galeri', [PublicGaleriController::class, 'index'])
    ->name('galeri.index');


// ==========================================
// AUTHENTICATION
// ==========================================

Route::get('/login', [LoginController::class, 'index'])
    ->name('login');

Route::post('/login', [LoginController::class, 'actionLogin'])
    ->name('login.action');

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ==========================================
// ADMIN BENTO KOPI
// ==========================================

Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')
    ->group(function () {

        // DASHBOARD
        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');


        // ==================================
        // MENU ADMIN
        // ==================================

        Route::get('/menus/pdf', [AdminMenuController::class, 'exportPdf'])
            ->name('menus.pdf');

        Route::get('/menus/{menu}/pdf', [AdminMenuController::class, 'exportSinglePdf'])
            ->name('menus.pdf.single');

        Route::resource('menus', AdminMenuController::class)
            ->except(['show']);


        // ==================================
        // ARTIKEL ADMIN
        // ==================================

        Route::resource('artikels', ArtikelController::class);


        // ==================================
        // GALERI ADMIN
        // ==================================

        Route::resource('galeris', AdminGaleriController::class)
            ->except(['show']);


        // ==================================
        // PROFIL PERUSAHAAN ADMIN
        // ==================================

        Route::resource('profil-perusahaan', ProfilPerusahaanController::class)
            ->except(['show']);

    });
