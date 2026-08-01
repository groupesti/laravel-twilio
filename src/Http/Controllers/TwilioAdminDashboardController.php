<?php

declare(strict_types=1);

namespace Twilio\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Routing\Controller;
use Twilio\Actions\BuildTwilioDashboardDataAction;

class TwilioAdminDashboardController extends Controller
{
    public function __invoke(BuildTwilioDashboardDataAction $action): View
    {
        return view('apps.twilio.dashboard', $action->handle());
    }
}
