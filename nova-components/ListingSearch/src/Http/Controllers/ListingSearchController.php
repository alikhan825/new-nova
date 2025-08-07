<?php

namespace D4a\ListingSearch\Http\Controllers;

use App\Http\Controllers\Api\V1\ListingController;
use App\Http\Controllers\Api\V1\SearchController;
use App\Models\Client;
use App\Models\Listing;
use D4a\ListingSearch\Http\Resources\ClientResource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ListingSearchController
{
    /**
     * @var SearchController
     */
    private SearchController $searchController;

    /**
     * @var ListingController
     */
    private ListingController $listingController;

    /**
     * Create a new controller instance.
     *
     * @param SearchController $searchController
     * @param ListingController $listingController
     */
    public function __construct(SearchController $searchController, ListingController $listingController)
    {
        $this->searchController = $searchController;
        $this->listingController = $listingController;
    }

    /**
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(Request $request)
    {
        return $this->searchController->index($request);
    }

    /**
     * @param Request $request
     * @param $id
     * @return \App\Http\Resources\Listing
     */
    public function show(Request $request, $id)
    {
        return $this->listingController->show($request, $id);
    }

    /**
     * @param Request $request
     * @param $id
     * @return void
     */
    public function rate(Request $request, $id)
    {
        $this->listingController->rate($request, $id);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function favorite(Request $request, $id)
    {
        return $this->listingController->favorite($request, $id);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function favorited(Request $request, $id)
    {
        return $this->listingController->favorited($request, $id);
    }

    /**
     * @param Request $request
     * @param $id
     */
    public function saveReview(Request $request, $id)
    {
        $this->listingController->saveReview($request, $id);
    }

    /**
     * @param Request $request
     * @param $id
     * @return Listing|Builder|Model|object|null
     */
    public function getReview(Request $request, $id)
    {
        return $this->listingController->getReview($request, $id);
    }

    /**
     * @param Request $request
     * @param $id
     * @return mixed
     */
    public function chatNow(Request $request, $id)
    {
        return $this->listingController->chatNow($request, $id);
    }

    public function clients(Request $request)
    {
        return ClientResource::collection(Client::query()->where('user_id',$request->user()->id)->get());
    }
} 