<?php

use App\Http\Controllers\Admin\AccountSettingsController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\CaseStudyController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\TaxonomyController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\PublicAuthController;
use Illuminate\Support\Facades\Route;

// ================= FRONTEND PUBLIK =================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/media/case-study/{id}', [MediaController::class, 'caseStudy'])->whereNumber('id')->name('media.case-study');
Route::get('/media/post/{id}', [MediaController::class, 'post'])->whereNumber('id')->name('media.post');
Route::get('/unit-mobil', [HomeController::class, 'caseStudies'])->name('case-studies.index');
Route::get('/unit-mobil/{slug}', [HomeController::class, 'showCaseStudy'])->name('case-studies.show');

// Redirect permanen (301) dari URL lama /studi-kasus ke /unit-mobil agar link lama tetap aman
Route::get('/studi-kasus', function (\Illuminate\Http\Request $request) {
    $qs = $request->getQueryString();

    return redirect('/unit-mobil' . ($qs ? '?' . $qs : ''), 301);
});
Route::get('/studi-kasus/{slug}', function (string $slug, \Illuminate\Http\Request $request) {
    $qs = $request->getQueryString();

    return redirect('/unit-mobil/' . $slug . ($qs ? '?' . $qs : ''), 301);
});

Route::get('/berita', [HomeController::class, 'news'])->name('news.index');
Route::get('/berita/{slug}', [HomeController::class, 'showPost'])->name('news.show');
Route::get('/artikel', [HomeController::class, 'articles'])->name('articles.index');
Route::get('/artikel/{slug}', [HomeController::class, 'showPost'])->name('articles.show');
Route::post('/hubungi-kami', [HomeController::class, 'storeContact'])->name('contact.store');

// Autentikasi Pengunjung / Pembaca ("Masuk / Daftar")
Route::get('/masuk', [PublicAuthController::class, 'showLogin'])->name('public.login');
Route::post('/masuk', [PublicAuthController::class, 'login'])->name('public.login.submit');
Route::get('/daftar', [PublicAuthController::class, 'showRegister'])->name('public.register');
Route::post('/daftar', [PublicAuthController::class, 'register'])->name('public.register.submit');
Route::post('/keluar', [PublicAuthController::class, 'logout'])->name('public.logout');

// ================= ADMIN BACKEND =================
Route::prefix('backoffice')->name('admin.')->group(function () {
    // Login Admin
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');

    // Area Terproteksi Admin
    Route::middleware('admin')->group(function () {
        Route::get('/', fn () => redirect()->route('admin.dashboard'));
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        // Dashboard & Analitik
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/chart-data', [DashboardController::class, 'chartData'])->name('dashboard.chart-data');
        Route::get('/pencarian', [DashboardController::class, 'search'])->name('search');

        // CRUD Studi Kasus Mobil
        Route::get('/studi-kasus', [CaseStudyController::class, 'index'])->name('case-studies.index');
        Route::get('/studi-kasus/create', [CaseStudyController::class, 'create'])->name('case-studies.create');
        Route::post('/studi-kasus', [CaseStudyController::class, 'store'])->name('case-studies.store');
        Route::get('/studi-kasus/{caseStudy}/edit', [CaseStudyController::class, 'edit'])->name('case-studies.edit');
        Route::put('/studi-kasus/{caseStudy}', [CaseStudyController::class, 'update'])->name('case-studies.update');
        Route::delete('/studi-kasus/{caseStudy}', [CaseStudyController::class, 'destroy'])->name('case-studies.destroy');

        // Manajemen Konten (Berita & Artikel)
        Route::get('/konten', [PostController::class, 'index'])->name('posts.index');
        Route::get('/konten/create', [PostController::class, 'create'])->name('posts.create');
        Route::post('/konten', [PostController::class, 'store'])->name('posts.store');
        Route::get('/konten/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
        Route::put('/konten/{post}', [PostController::class, 'update'])->name('posts.update');
        Route::delete('/konten/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

        // Kategori & Tag
        Route::get('/kategori-tag', [TaxonomyController::class, 'index'])->name('taxonomy.index');
        Route::post('/kategori', [TaxonomyController::class, 'storeCategory'])->name('categories.store');
        Route::put('/kategori/{category}', [TaxonomyController::class, 'updateCategory'])->name('categories.update');
        Route::delete('/kategori/{category}', [TaxonomyController::class, 'destroyCategory'])->name('categories.destroy');
        Route::post('/tag', [TaxonomyController::class, 'storeTag'])->name('tags.store');
        Route::put('/tag/{tag}', [TaxonomyController::class, 'updateTag'])->name('tags.update');
        Route::delete('/tag/{tag}', [TaxonomyController::class, 'destroyTag'])->name('tags.destroy');

        // Pesan Masuk (Hubungi Kami)
        Route::get('/pesan', [ContactMessageController::class, 'index'])->name('messages.index');
        Route::patch('/pesan/{message}/read', [ContactMessageController::class, 'markAsRead'])->name('messages.read');
        Route::delete('/pesan/{message}', [ContactMessageController::class, 'destroy'])->name('messages.destroy');

        // Pengaturan Akun
        Route::get('/pengaturan-akun', [AccountSettingsController::class, 'index'])->name('settings.account');
        Route::put('/pengaturan-akun/profil', [AccountSettingsController::class, 'updateProfile'])->name('settings.profile');
        Route::put('/pengaturan-akun/password', [AccountSettingsController::class, 'updatePassword'])->name('settings.password');
    });
});
