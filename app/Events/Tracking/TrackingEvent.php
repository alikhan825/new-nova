<?php

namespace App\Events\Tracking;

use App\Models\Listing;
use Illuminate\Http\Request;

class TrackingEvent
{
    /**
     * @var Listing
     */
    public Listing $listing;

    /**
     * @var string
     */
    public ?string $meta;

    /**
     * @var int
     */
    public ?int $userId;

    /**
     * Create a new event instance.
     *
     * @param Listing $listing
     * @param Request $request
     */
    public function __construct(Listing $listing, Request $request)
    {
        $meta = [
            'params' => $request->all(),
            'referer' => $request->header('referer')
        ];
        $this->listing = $listing;
        $this->userId = $request->user() ? $request->user()->id : null;
        $this->meta = json_encode($meta);
    }


} 