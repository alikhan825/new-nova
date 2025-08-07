<?php

namespace App\Nova\Metrics;

use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Metrics\Value;
use Laravel\Nova\Metrics\ValueResult;
use App\Models\Listing;

class ListingsDisplay extends Value
{
    /**
     * Calculate the value of the metric.
     */
    public function calculate(NovaRequest $request): ValueResult
    {
        $listings = Listing::take(6)->get();
        
        return $this->result($listings->count());
    }

    /**
     * Get the ranges available for the metric.
     *
     * @return array<int|string, string>
     */
    public function ranges(): array
    {
        return [
            'ALL' => 'All Time',
        ];
    }

    /**
     * Get the URI key for the metric.
     */
    public function uriKey(): string
    {
        return 'listings-display';
    }

    /**
     * Get the displayable name of the metric.
     */
    public function name(): string
    {
        return 'Recent Listings';
    }
} 