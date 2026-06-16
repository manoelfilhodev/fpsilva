<?php

use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BudgetRequestController;
use App\Http\Controllers\Admin\CompanySettingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryImageController;
use App\Http\Controllers\Admin\PageContentController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicSiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicSiteController::class, 'home'])->name('home');
Route::get('/sobre', [PublicSiteController::class, 'about'])->name('about');
Route::get('/servicos', [PublicSiteController::class, 'services'])->name('services');
Route::get('/galeria', [PublicSiteController::class, 'gallery'])->name('gallery');
Route::get('/orcamento', [PublicSiteController::class, 'budget'])->name('budget');
Route::post('/orcamento', [PublicSiteController::class, 'storeBudget'])->name('budget.store');
Route::get('/contato', [PublicSiteController::class, 'contact'])->name('contact');
Route::get('/robots.txt', [PublicSiteController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [PublicSiteController::class, 'sitemap'])->name('sitemap');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('/empresa', [CompanySettingController::class, 'edit'])->name('company.edit');
    Route::put('/empresa', [CompanySettingController::class, 'update'])->name('company.update');
    Route::get('/paginas', [PageContentController::class, 'index'])->name('pages.index');
    Route::get('/paginas/criar', [PageContentController::class, 'create'])->name('pages.create');
    Route::post('/paginas', [PageContentController::class, 'store'])->name('pages.store');
    Route::get('/paginas/{pageContent}/editar', [PageContentController::class, 'edit'])->name('pages.edit');
    Route::put('/paginas/{pageContent}', [PageContentController::class, 'update'])->name('pages.update');
    Route::delete('/paginas/{pageContent}', [PageContentController::class, 'destroy'])->name('pages.destroy');
    Route::resource('servicos', ServiceController::class)->except(['show'])->parameters(['servicos' => 'service'])->names('services');
    Route::resource('galeria', GalleryImageController::class)->except(['show'])->parameters(['galeria' => 'gallery'])->names('gallery');
    Route::resource('banners', BannerController::class)->except(['show']);
    Route::get('/orcamentos', [BudgetRequestController::class, 'index'])->name('budget-requests.index');
    Route::get('/orcamentos/{budgetRequest}', [BudgetRequestController::class, 'show'])->name('budget-requests.show');
    Route::put('/orcamentos/{budgetRequest}', [BudgetRequestController::class, 'update'])->name('budget-requests.update');
});
