<?php

namespace App\Events\Listings;

use App\Models\Listing;

class ChatRequest
{

    public Listing $listing;
    public string $replyNumber;

    /**
     * Create a new event instance.
     *
     * @param Listing $listing
     * @param string $replyNumber
     */
    public function __construct(Listing $listing, string $replyNumber)
    {
        $this->listing = $listing;
        $this->replyNumber = $replyNumber;
    }


} 