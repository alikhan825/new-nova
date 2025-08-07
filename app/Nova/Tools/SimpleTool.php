<?php

namespace App\Nova\Tools;

use Laravel\Nova\Tool;

class SimpleTool extends Tool
{
    /**
     * Build the menu that renders the navigation links for the tool.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return mixed
     */
    public function menu(\Illuminate\Http\Request $request)
    {
        return \Laravel\Nova\Menu\MenuSection::make('Simple Tool')
            ->icon('cog');
    }
}
