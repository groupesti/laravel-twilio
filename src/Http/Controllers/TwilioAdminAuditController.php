<?php

declare(strict_types=1);

namespace Twilio\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Routing\Controller;

class TwilioAdminAuditController extends Controller
{
    public function __invoke(): View
    {
        return view('apps.twilio.audit');
    }
}
