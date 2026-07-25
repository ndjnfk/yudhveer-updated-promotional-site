<?php

use App\Models\GameCategory;
use App\Models\Keyword;
use App\Models\Service;
use App\Models\Slide;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $slides = Slide::where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();

    $categories = GameCategory::where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();

    return view('home', compact('slides', 'categories'));
})->name('home');

Route::get('/services', function () {
    $services = Service::where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();

    return view('services', compact('services'));
})->name('services');

Route::get('/key-words', function () {
    $keywords = Keyword::where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();

    return view('keywords', compact('keywords'));
})->name('keywords');
