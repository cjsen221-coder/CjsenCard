<?php

use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\DomaineController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\Temoignage;
use App\Http\Controllers\Admin\TemoignageController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CardController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\SiteController;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Exports\CardsExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\CardQrController;
use App\Http\Controllers\Admin\BlogCategoryController;


// Route::get('/', function () {
//     return view('site.accueil');
// });

    Route::get('/q/{code}', [CardQrController::class, 'resolve'])
        ->where('code', '[A-Za-z]+-\d+')
        ->middleware('throttle:60,1')
        ->name('qr.resolve');

    Route::get('/cards/{card:slug}', [CardController::class, 'show'])->name('cards.show');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [CardController::class, 'dashboard'])->name('dashboard');
    // Route::get('/cards', [CardController::class, 'index'])->name('cards.index');
    // Route::get('/create', [CardController::class, 'create'])->name('cards.create');
    Route::post('/cards', [CardController::class, 'store'])->name('cards.store');

    // Qr code
    Route::get('/qr-codes', [CardQrController::class, 'index'])->name('qr.index');
    // Génération des cartes membres PDF
    Route::get('/qr-codes/cartes', [CardQrController::class, 'cartes'])
        ->name('qr.cartes');

    Route::get('/qr-codes/{code}/carte', [CardQrController::class, 'carte'])
        ->where('code', '[A-Za-z]+-\d+')
        ->name('qr.carte');
    Route::post('/qr-codes/generate', [CardQrController::class, 'generate'])->name('qr.generate');
    Route::get('/qr-codes/zip', [CardQrController::class, 'zip'])->name('qr.zip');
    Route::get('/qr-codes/{code}/svg', [CardQrController::class, 'svg'])
        ->where('code', '[A-Za-z]+-\d+')->name('qr.svg');
    Route::get('/qr-codes/cartes', [CardQrController::class, 'cartes'])->name('qr.cartes');
    Route::get('/qr-codes/{code}/carte', [CardQrController::class, 'carte'])
        ->where('code', '[A-Za-z]+-\d+')->name('qr.carte');

    Route::get('/qr-scan', [CardQrController::class, 'scan'])->name('qr.scan');
    Route::get('/qr/{code}/assign', [CardQrController::class, 'assignForm'])
        ->where('code', '[A-Za-z]+-\d+')->name('qr.assign');
    Route::post('/qr/{code}/assign', [CardQrController::class, 'assign'])
        ->where('code', '[A-Za-z]+-\d+')->name('qr.assign.store');

    Route::get('/cards/{card}/edit', [CardController::class, 'edit'])->name('cards.edit');
    Route::put('/cards/{card}', [CardController::class, 'update'])->name('cards.update');
    Route::delete('/cards/{card}', [CardController::class, 'destroy'])->name('cards.destroy');

    Route::get('/cards/{card}/qr', [CardController::class, 'showQr'])->name('cards.qr');
    // Route::get('/cards/{card}', [CardController::class, 'show'])->name('cards.show');

    //Gérer les articles
    // Route::resource('blogs', BlogController::class);
    Route::resource('articles', BlogController::class)
        ->parameters(['articles' => 'blog'])
        ->names('blogs');
    // Route::resource('medias', MediaController::class);
    // Route::resource('medias', MediaController::class);
    Route::resource('evenements', MediaController::class)
        ->parameters(['evenements' => 'event'])
        ->except(['show'])
        ->names('medias');
    Route::delete('media-image/{media}', [MediaController::class, 'destroyImage'])->name('destroyImage');
    Route::resource('videos', VideoController::class);

    //Gérer les catégories
    Route::resource('categories-blog', BlogCategoryController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->parameters(['categories-blog' => 'category'])
        ->names('blog-categories');

    // Gérer les domaines d'action
    Route::resource('domaine', DomaineController::class);

    // Gérer les témoignages
    Route::resource('temoignage', TemoignageController::class);
    Route::patch('temoignage/{temoignage}/approve', [TemoignageController::class, 'approve'])
        ->name('temoignage.approve');

    Route::get('/cards/export/excel', function () {
        return Excel::download(new CardsExport, 'liste-cartes.xlsx');
    })->name('cards.export.excel');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});






// Les routes du site
// Route::group(
//     [
//         'prefix' => LaravelLocalization::setLocale(),
//         'middleware' => ['web']
//     ],
//     function () {
Route::get('/', [SiteController::class, 'accueil'])->name('site.accueil');
Route::get('/domaines', [SiteController::class, 'domaines'])->name('site.domaines');
// Page détails générique (pour causerie, projet, etc.)
Route::get('/domaine/{type}/{id}', [SiteController::class, 'show_domaine'])->name('domaine.details');
Route::get('/domaines/{type}', [SiteController::class, 'showByType'])->name('domaines.type');

Route::get('/apropos', [SiteController::class, 'apropos'])->name('site.apropos');
Route::get('/equipe', [SiteController::class, 'equipe'])->name('site.equipe');

Route::get('/mediatheque', [SiteController::class, 'mediatheque'])->name('site.mediatheque');
Route::get('/mediatheque/{photo}', [SiteController::class, 'showPhoto'])->name('photo.show');

Route::get('/blog', [SiteController::class, 'blog'])->name('site.blog');
Route::get('/blog/{blog}', [SiteController::class, 'show_blog'])->name('blog.show');

Route::get('/contact', [SiteController::class, 'contact'])->name('site.contact');
Route::post('/contact', [SiteController::class, 'send'])->name('site.contact.send');
// web.php
Route::post('/newsletter', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

Route::post('/temoignages/store', [TemoignageController::class, 'storeUser'])
    ->name('temoignages.store.user');
//     }
// );


// Route::group(
//     [
//         'prefix' => LaravelLocalization::setLocale(),
//         'middleware' => ['web']
//     ],
//     function () {
//         Route::get('/', function () {
//             return view('home'); // une seule vue !
//         })->name('home');

//         Route::get('/contact', function () {
//             return view('contact');
//         })->name('contact');
//     }
// );


require __DIR__ . '/auth.php';
