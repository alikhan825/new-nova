<?php

namespace App\Nova\Dashboards;

use Laravel\Nova\Dashboards\Main as Dashboard;
use App\Models\Listing;

class Main extends Dashboard
{
    /**
     * Get the cards for the dashboard.
     *
     * @return array<int, \Laravel\Nova\Card>
     */
    public function cards(): array
    {
        return [];
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        $listings = Listing::take(12)->get();
        
        return view('nova.dashboards.main-simple', [
            'listings' => $listings
        ]);
    }
}