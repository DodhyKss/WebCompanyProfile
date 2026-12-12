<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PageController;
use App\Http\Controllers\DocsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\NavbarController;
use App\Http\Controllers\Admin\HeroController;
use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\ContactInfoController;
use App\Http\Controllers\Admin\SocialLinkController;
use App\Http\Controllers\Admin\FooterController;
use App\Http\Controllers\Admin\ContactSubmissionController;

// Public Routes
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/article/{slug}', [PageController::class, 'articleDetail'])->name('article.detail');
Route::post('/contact', [PageController::class, 'submitContact'])->name('contact.submit');

// Documentation Routes
Route::get('/docs', [DocsController::class, 'index'])->name('docs.index');
Route::get('/docs/{page}', [DocsController::class, 'show'])->name('docs.show');

// Auth Routes
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/', function() {
        return redirect()->route('admin.dashboard');
    });
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    Route::get('/settings', [SiteSettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SiteSettingController::class, 'update'])->name('settings.update');
    
    Route::resource('navbar', NavbarController::class)->except(['create', 'show', 'edit']);
    Route::post('navbar/reorder', [NavbarController::class, 'reorder'])->name('navbar.reorder');
    
    Route::resource('hero', HeroController::class)->except(['create', 'show', 'edit']);
    
    Route::get('/about', [AboutController::class, 'index'])->name('about.index');
    Route::post('/about', [AboutController::class, 'update'])->name('about.update');
    
    Route::resource('services', ServiceController::class)->except(['create', 'show', 'edit']);
    Route::resource('portfolio', PortfolioController::class)->except(['create', 'show', 'edit']);
    Route::resource('team', TeamController::class)->except(['create', 'show', 'edit']);
    Route::resource('testimonials', TestimonialController::class)->except(['create', 'show', 'edit']);
    
    Route::resource('articles', ArticleController::class);
    
    Route::get('/contact-info', [ContactInfoController::class, 'index'])->name('contact-info.index');
    Route::post('/contact-info', [ContactInfoController::class, 'update'])->name('contact-info.update');
    
    Route::resource('social-links', SocialLinkController::class)->except(['create', 'show', 'edit']);
    Route::resource('footer', FooterController::class)->except(['create', 'show', 'edit']);
    Route::resource('gallery', \App\Http\Controllers\Admin\GalleryController::class)->except(['create', 'show', 'edit']);
    Route::resource('videos', \App\Http\Controllers\Admin\VideoController::class)->except(['create', 'show', 'edit']);
    Route::resource('packages', \App\Http\Controllers\Admin\PackageController::class)->except(['create', 'show', 'edit']);
    Route::resource('partners', \App\Http\Controllers\Admin\PartnerController::class)->except(['create', 'show', 'edit']);
    
    Route::get('/submissions', [ContactSubmissionController::class, 'index'])->name('submissions.index');
    Route::get('/submissions/{submission}', [ContactSubmissionController::class, 'show'])->name('submissions.show');
    Route::delete('/submissions/{submission}', [ContactSubmissionController::class, 'destroy'])->name('submissions.destroy');
});
