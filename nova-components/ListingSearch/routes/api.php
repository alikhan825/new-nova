<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Tool API Routes
|--------------------------------------------------------------------------
|
| Here is where you may register API routes for your tool. These routes
| are loaded by the ServiceProvider of your tool. They are protected
| by your tool's "Authorize" middleware by default. Now, go build!
|
*/

Route::any('/search', 'ListingSearchController@index');
Route::any('/rate/{listingId}', 'ListingSearchController@rate');
Route::any('/favorite/{listingId}', 'ListingSearchController@favorite');
Route::any('/favorited/{listingId}', 'ListingSearchController@favorited');
Route::any('/listing/{listingId}', 'ListingSearchController@show');
Route::get('/listing/{listingId}/review', 'ListingSearchController@getReview');
Route::post('/listing/{listingId}/review', 'ListingSearchController@saveReview');
Route::any('/listing/{listingId}/chat-now', 'ListingSearchController@chatNow');
Route::get('/clients','ListingSearchController@clients'); 