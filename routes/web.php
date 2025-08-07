<?php

use Illuminate\Support\Facades\Route;
use App\Models\Listing;
use App\Http\Controllers\ListingSearchController;

Route::get('/', function () {
    return view('welcome');
});

// Listing Search Tool Route
Route::get('/listing-search', [ListingSearchController::class, 'index'])->name('listing-search.index');


