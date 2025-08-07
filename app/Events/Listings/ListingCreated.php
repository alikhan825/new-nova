<?php

namespace App\Events\Listings;

use App\Models\Listing;

class ListingCreated
{

    public $listing;

    /**
     * Create a new event instance.
     *
     * @param Listing $listing
     */
    public function __construct(Listing $listing)
    {
        $this->listing = $listing;
    }


} 