<?php

namespace D4a\ListingSearch;

use Laravel\Nova\Nova;
use Laravel\Nova\Tool;

class SimpleListingSearch extends Tool
{
    /**
     * Perform any tasks that need to happen when the tool is booted.
     *
     * @return void
     */
    public function boot()
    {
        \Log::info('SimpleListingSearch tool is being booted');
    }

    /**
     * Get the menu that should be displayed for the tool.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return mixed
     */
    public function menu(\Illuminate\Http\Request $request)
    {
        return \Laravel\Nova\Menu\MenuSection::make('Simple Listing Search')
            ->path('/simple-listing-search')
            ->icon('search');
    }
}
