<?php

declare(strict_types=1);

namespace Twilio\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Routing\Controller;
use Twilio\Models\TwilioStatus;

class TwilioAdminStatusController extends Controller
{
    public function index(): View
    {
        return view('apps.twilio.statuses', [
            'statuses' => TwilioStatus::query()
                ->orderBy('type')
                ->orderBy('sort_order')
                ->get()
                ->groupBy('type'),
        ]);
    }
}
