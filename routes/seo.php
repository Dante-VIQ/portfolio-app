<?php

use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', function () {
    $baseUrl = rtrim(config('app.url'), '/');


$pages = [
    ['url' => $baseUrl . '/', 'priority' => '1.0'],
    ['url' => $baseUrl . '/about', 'priority' => '0.7'],
    ['url' => $baseUrl . '/expertise', 'priority' => '0.8'],
    ['url' => $baseUrl . '/experience', 'priority' => '0.8'],

    // Project case studies
    ['url' => $baseUrl . '/projects/minicodeagent', 'priority' => '0.9'],
    ['url' => $baseUrl . '/projects/ride-aide', 'priority' => '0.9'],
    ['url' => $baseUrl . '/projects/vumbi-ventures', 'priority' => '0.9'],
    ['url' => $baseUrl . '/projects/revora', 'priority' => '0.9'],
    ['url' => $baseUrl . '/projects/amazing-palace', 'priority' => '0.9'],
    ['url' => $baseUrl . '/projects/gb-handyman', 'priority' => '0.9'],
];


    return response()
        ->view('seo.sitemap', compact('pages'))
        ->header('Content-Type', 'application/xml');
})->name('sitemap');
