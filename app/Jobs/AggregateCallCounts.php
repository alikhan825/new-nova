<?php

namespace App\Jobs;

use App\Models\Listing;
use App\Models\PhoneCall;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class AggregateCallCounts implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $phoneCall;

    /**
     * Create a new job instance.
     *
     * @param PhoneCall $phoneCall
     */
    public function __construct(PhoneCall $phoneCall)
    {
        $this->phoneCall = $phoneCall;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
       // $this->phoneCall->
    }
} 