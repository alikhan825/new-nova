<?php

namespace App\Nova\Tools;

use Laravel\Nova\Nova;
use Laravel\Nova\Tool;

class TestTool extends Tool
{
    /**
     * Perform any tasks that need to happen when the tool is booted.
     *
     * @return void
     */
    public function boot()
    {
        \Log::info('TestTool is being booted');
    }

    /**
     * Build the menu that renders the navigation links for the tool.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return mixed
     */
    public function menu(\Illuminate\Http\Request $request)
    {
        return \Laravel\Nova\Menu\MenuSection::make('Test Tool')
            ->icon('cog');
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('nova.tools.test-tool');
    }

    /**
     * Determine if the element should be displayed for the given request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    public function authorize(\Illuminate\Http\Request $request)
    {
        return true;
    }
}
