<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;

Route::view('/', 'pages.home')->name('home');;

Route::view('/projects/minicodeagent', 'pages.projects.minicodeagent')
    ->name('projects.minicodeagent');

Route::view('/about', 'pages.about')->name('about');
Route::view('/expertise', 'pages.expertise')->name('expertise');
Route::view('/experience', 'pages.experience')->name('experience');
Route::view('/projects/ride-aide', 'pages.projects.ride-aide')
    ->name('projects.ride-aide');
Route::view('/projects/vumbi-ventures', 'pages.projects.vumbi-ventures')
    ->name('projects.vumbi-ventures');

Route::view('/projects/revora', 'pages.projects.revora')
    ->name('projects.revora');

Route::view('/projects/amazing-palace', 'pages.projects.amazing-palace')
    ->name('projects.amazing-palace');

Route::view('/projects/gb-handyman', 'pages.projects.gb-handyman')
    ->name('projects.gb-handyman');

Route::post('/contact', [ContactMessageController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('/contact-messages', [AdminContactMessageController::class, 'index'])
                ->name('contact-messages.index');

            Route::get('/contact-messages/{contactMessage}', [AdminContactMessageController::class, 'show'])
                ->name('contact-messages.show');

            Route::patch('/contact-messages/{contactMessage}/read', [AdminContactMessageController::class, 'toggleRead'])
                ->name('contact-messages.toggle-read');

            Route::delete('/contact-messages/{contactMessage}', [AdminContactMessageController::class, 'destroy'])
                ->name('contact-messages.destroy');
        });
});

require __DIR__ . '/settings.php';
