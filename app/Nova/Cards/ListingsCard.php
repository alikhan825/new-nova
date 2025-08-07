<?php

namespace App\Nova\Cards;

use Laravel\Nova\Card;
use App\Models\Listing;

class ListingsCard extends Card
{
    /**
     * The width of the card (1/3, 1/2, or full).
     *
     * @var string
     */
    public $width = 'full';

    /**
     * Get the component name for the element.
     */
    public function component(): string
    {
        return 'listings-card';
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        $listings = Listing::take(12)->get();
        
        return view('nova.cards.listings-card', [
            'listings' => $listings
        ]);
    }
} 