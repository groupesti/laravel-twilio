<?php

declare(strict_types=1);

namespace Twilio\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Symfony\Component\HttpFoundation\Response;
use Twilio\Actions\HandleInboundTwilioMessageAction;
use Twilio\Actions\HandleTwilioMessageStatusAction;
use Twilio\Support\TwilioPayload;
use Twilio\TwiML\MessagingResponse;

class TwilioMessagingWebhookController extends Controller
{
    public function inbound(Request $request, HandleInboundTwilioMessageAction $action): Response
    {
        $action->handle(TwilioPayload::fromRequest($request));

        return response((string) new MessagingResponse, Response::HTTP_OK)
            ->header('Content-Type', 'text/xml');
    }

    public function status(Request $request, HandleTwilioMessageStatusAction $action): Response
    {
        $action->handle(TwilioPayload::fromRequest($request));

        return response()->noContent();
    }
}
