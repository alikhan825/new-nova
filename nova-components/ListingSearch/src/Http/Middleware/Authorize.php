<?php

namespace D4a\ListingSearch\Http\Middleware;

use D4a\ListingSearch\ListingSearch;
use Laravel\Nova\Nova;

class Authorize
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Illuminate\Http\Response
     */
    public function handle($request, $next)
    {
        if (! optional($request->user())->can('view listing search')) {
            abort(403);
        }

        return $next($request);
    }
} 