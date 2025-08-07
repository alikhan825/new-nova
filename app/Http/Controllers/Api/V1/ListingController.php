<?php

namespace App\Http\Controllers\Api\V1;

use App\Events\Listings\ChatRequest;
use App\Events\Tracking\ListingView;
use App\Services\ListingService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\Listing as ListingResource;
use Illuminate\Support\Facades\Validator;

class ListingController extends Controller
{

    /**
     * @var ListingService
     */
    private ListingService $listingService;

    /**
     * Create a new controller instance.
     *
     * @param ListingService $listingService
     */
    public function __construct(ListingService $listingService)
    {
        $this->listingService = $listingService;
    }

    /**
     * Display the specified resource.
     *
     * @param Request $request
     * @param int|string $id
     * @return ListingResource
     */
    public function show(Request $request, $id)
    {
        if(is_numeric($id)) {
            $listing = $this->listingService->find($id);
        } else {
            $listing = $this->listingService->findBySlug($id);
        }

        event(new ListingView($listing, $request));
        return new ListingResource($listing);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function rate(Request $request, $id)
    {
        $rating = $request->input('rating');
        return $this->listingService->rateById($id, $request->user(), $rating);
    }

    public function favorite(Request $request, $id)
    {
        return response()->json(['favorited' => $this->listingService->addToFavorites($id)]);
    }

    public function favorited(Request $request, $id)
    {
        return response()->json(['favorited' => $this->listingService->isFavoritedByUserId($id, $request->user()->id)]);
    }

    public function saveReview(Request $request, $id)
    {
        $review = $request->input('review');
        return $this->listingService->reviewById($id, $request->user(), $review);
    }

    public function getReview(Request $request, $id)
    {
        return response()->json(
            ['review' => $this->listingService->findReviewByIdAndUserId($id, $request->user()->id)]
        );
    }

    public function chatNow(Request $request, $id)
    {
        $this->chatNowValidator($request->all())->validate();
        return $this->listingService->chatNowRequest($id, $request->input('phone'));
    }

    public function chatNowValidator($data)
    {
        return Validator::make(
            $data,
            [
                'phone' => ['required', 'phone'],
            ]
        );
    }
} 