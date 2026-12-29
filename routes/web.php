<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AvatarController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FormationsController;
use App\Http\Controllers\GenderController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\PaiementInfoController;
use App\Http\Controllers\PhoneController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\ReportingController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SiteInfoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
Route pour les pages de blog
$request -> path() : renvoie le chemin de l'URL actuelle
$request -> url() : renvoie l'URL complète actuelle
$request -> all() : renvoie toutes les données de la requête
$request -> input() : renvoie la valeur d'un champ spécifique de la requête
*/

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/team', [AdminController::class, 'index'])->name('team');
    Route::get('/messages', [AdminController::class, 'showMessage'])->name('messages');
    Route::get('/formations', [AdminController::class, 'dashboardFormations'])->name('formations');
    Route::get('/analytics', [AdminController::class, 'showAnalytics'])->name('analytics');
    Route::get('/reports', [ReportingController::class, 'index'])->name('reports');
});

// Public routes
Route::view('/', 'welcome')->name('home');

// Authenticated routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [NewsletterController::class, 'dashboard'])->name('dashboard');
    Route::get('/formations', [FormationsController::class, 'dashboardUser'])->name('formations');
    Route::view('/messages', 'messages')->name('messages');
    Route::view('/website', 'website')->name('website');
    Route::view('/paiement-methods', 'paiement-methods')->name('paiement-methods');
    Route::get('/newsletter', [NewsletterController::class, 'index'])->name('newsletter');
    Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');
    Route::view('/devis', 'quoteform')->name('quoteform');
    Route::post('/devis', [QuoteController::class, 'submitQuote'])->name('submit.quote');
});

// Site Info & Paiement Info (API JSON de l'espace client)
Route::middleware('auth')->group(function () {
    Route::post('/add-site-info', [SiteInfoController::class, 'store']);
    Route::get('/get-site-info', [SiteInfoController::class, 'getSiteInfo']);
    Route::delete('/delete-site-info', [SiteInfoController::class, 'deleteSiteInfo']);

    Route::post('/add-paiement-info', [PaiementInfoController::class, 'store']);
    Route::get('/get-paiement-info', [PaiementInfoController::class, 'getPaiementInfo']);
    Route::delete('/delete-paiement-info', [PaiementInfoController::class, 'deletePaiementInfo']);
});

// Profile, Address, Avatar, Phone, and Gender routes
Route::middleware('auth')->prefix('profile')->name('profile.')->group(function () {
    Route::get('/', [ProfileController::class, 'edit'])->name('edit');
    Route::patch('/', [ProfileController::class, 'update'])->name('update');
    Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
});

Route::middleware('auth')->prefix('address')->name('address.')->group(function () {
    Route::get('/', [AddressController::class, 'edit'])->name('edit');
    Route::patch('/', [AddressController::class, 'update'])->name('update');
});

Route::middleware('auth')->prefix('avatar')->name('avatar.')->group(function () {
    Route::get('/', [AvatarController::class, 'edit'])->name('edit');
    Route::patch('/', [AvatarController::class, 'update'])->name('update');
});

Route::middleware('auth')->prefix('phone')->name('phone.')->group(function () {
    Route::get('/', [PhoneController::class, 'edit'])->name('edit');
    Route::patch('/', [PhoneController::class, 'update'])->name('update');
});

Route::middleware('auth')->prefix('gender')->name('gender.')->group(function () {
    Route::get('/', [GenderController::class, 'edit'])->name('edit');
    Route::patch('/', [GenderController::class, 'update'])->name('update');
});

// Blog routes
Route::prefix('blog')->name('blog.')->controller(BlogController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('{blogs}', 'show')->name('show');
});

// Article routes
Route::prefix('articles')->name('articles.')->controller(ArticleController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('{article}', 'show')->name('show');
});

// About routes
Route::prefix('about')->name('about.')->controller(AboutController::class)->group(function () {
    Route::get('/', 'index')->name('index');
});

// Services routes
Route::prefix('services')->name('services.')->controller(ServiceController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/consultation', 'consultation')->name('consultation');
    Route::get('/support', 'support')->name('support');
    Route::get('/formation', [FormationsController::class, 'formation'])->name('formation');
    Route::get('/developpement', 'developpement')->name('developpement');
    Route::get('/conception', 'conception')->name('conception');
    Route::get('/hebergement', 'hebergement')->name('hebergement');
});

// Cart, Checkout & Paiement (réservés aux utilisateurs connectés)
Route::middleware('auth')->group(function () {
    Route::prefix('cart')->name('cart.')->controller(CartController::class)->group(function () {
        Route::post('/add', 'addToCart')->name('add');
        Route::get('/', 'viewCart')->name('view');
        Route::post('/updateQuantity', 'updateQuantity')->name('updateQuantity');
    });

    Route::prefix('checkout')->name('checkout.')->controller(CheckoutController::class)->group(function () {
        Route::get('/', 'showForm')->name('form');
        Route::post('/submit', 'handleForm')->name('submit');
        Route::get('/complete', 'orderComplete')->name('complete');
    });

    Route::prefix('paiement')->name('paiement.')->controller(PaiementController::class)->group(function () {
        Route::get('/', 'showForm')->name('view');
        Route::post('/submit', 'handleFormPaiement')->name('submit');
    });
});

// Contact routes
Route::prefix('contact')->name('contact.')->controller(ContactController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'submit')->name('submit');
});

// Projects routes
Route::prefix('project')->name('project.')->controller(ProjectController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('{project}', 'show')->name('show');
});

// Load additional routes
require __DIR__.'/auth.php';
