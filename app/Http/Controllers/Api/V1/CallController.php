<?php

namespace App\Http\Controllers\Api\V1;

use App\Events\IncomingCall;
use App\Http\Controllers\Controller;
use App\Services\CallService;
use Illuminate\Http\Request;
use Twilio\Exceptions\ConfigurationException;
use Twilio\TwiML\VoiceResponse;

class CallController extends Controller
{
    private $callService;


    /**
     * Create a new controller instance.
     *
     * @param CallService $callService
     */
    public function __construct(CallService $callService)
    {
        $this->callService = $callService;
    }

    /**
     * Create new call and return call information
     * @param Request $request
     * @return \Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Http\Response
     * @throws ConfigurationException
     */
    public function store(Request $request){
        event(new IncomingCall($request->all()));
        return response($this->callService->getCallPayload($request->all()))->header('Content-Type', 'application/xml');
    }
} 