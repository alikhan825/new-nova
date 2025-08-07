<?php

namespace App\Http\Controllers\Api\V1;

use App\Events\Tracking\SearchImpression;
use App\Http\Controllers\Controller;
use App\Services\ListingService;
use Illuminate\Http\Request;
use App\Http\Resources\Listing as ListingResource;
use App\Models\Listing;

class SearchController extends Controller
{
    private $listingService;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(ListingService $listingService)
    {
        $this->listingService = $listingService;
        // $this->middleware('subscribed');

        // $this->middleware('verified');
    }


    /**
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(Request $request)
    {
        $specialtySlug = $request->get('specialty');
        $lienType = $request->get('lienType');
        $location = $request->get('location');
        $favorites = $request->get('favorites');

        if ($favorites) {
            $listings = $this->listingService->findFavorites($request->user())->paginate();
        } else {
            $listings = $this->listingService->search($location, $specialtySlug, $lienType)->paginate(50);
        }

        foreach ($listings as $listing)
        {
            event(new SearchImpression($listing, $request));
        }

        return ListingResource::collection($listings);
    }

    /**
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function featured(Request $request)
    {
        $listings = $this->listingService->findFeatured()->paginate();
        foreach ($listings as $listing)
        {
            event(new SearchImpression($listing, $request));
        }
        return ListingResource::collection($listings);
    }
} 