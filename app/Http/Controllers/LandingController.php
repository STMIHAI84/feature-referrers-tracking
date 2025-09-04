<?php

namespace App\Http\Controllers;

use App\Services\ReferralService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function __construct(
        protected ReferralService $referralService
    )
    {
    }

    public function show(Request $request): View
    {
        $entry = $this->referralService->trackReferral($request);
        $message = $this->referralService->getTrackingMessage($entry);

        return view('landing', compact('message', 'entry'));
    }
}
