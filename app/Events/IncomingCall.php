<?php

namespace App\Events;

class IncomingCall
{

    public $call_info;

    /**
     * Create a new event instance.
     *
     * @param array $call
     * @throws \Twilio\Exceptions\ConfigurationException
     */
    public function __construct($call)
    {
        $this->call_info = $call;
    }
} 