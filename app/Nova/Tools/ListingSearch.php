<?php

namespace App\Nova\Tools;

use Laravel\Nova\Nova;
use Laravel\Nova\Tool;

class ListingSearch extends Tool
{
    /**
     * Perform any tasks that need to happen when the tool is booted.
     *
     * @return void
     */
    public function boot()
    {
        // Debug: Log that the tool is being booted
        \Log::info('ListingSearch tool is being booted from app/Nova/Tools');
    }

    /**
     * Build the menu that renders the navigation links for the tool.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return mixed
     */
    public function menu(\Illuminate\Http\Request $request)
    {
        return \Laravel\Nova\Menu\MenuSection::make('Listing Search')
            ->icon('search');
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('listing-search.index');
    }

    /**
     * Determine if the element should be displayed for the given request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    public function authorize(\Illuminate\Http\Request $request)
    {
        return true; // Allow all users to see this tool
    }
}
