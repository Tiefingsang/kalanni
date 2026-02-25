<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebsiteController;

// Website routes - Kalanni
Route::controller(WebsiteController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/fonctionnalites', 'features')->name('features');
    Route::get('/solutions', 'solutions')->name('solutions');
    Route::get('/telechargement', 'download')->name('download');
    Route::get('/tutoriels', 'tutorials')->name('tutorials');
    Route::get('/documentation', 'documentation')->name('documentation');
    Route::get('/contact', 'contact')->name('contact');
    Route::get('/a-propos', 'about')->name('about');
    Route::get('/politique-confidentialite', 'privacy')->name('privacy');
    Route::get('/conditions-utilisation', 'terms')->name('terms');
});

// Changement de langue
Route::get('/lang/{locale}', function ($locale) {
    if (! in_array($locale, ['fr', 'en'])) {
        abort(400);
    }

    session(['locale' => $locale]);
    return redirect()->back();
});
