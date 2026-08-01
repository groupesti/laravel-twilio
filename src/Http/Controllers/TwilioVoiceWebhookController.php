<?php

declare(strict_types=1);

namespace Twilio\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Symfony\Component\HttpFoundation\Response;
use Twilio\Actions\HandleInboundTwilioCallAction;
use Twilio\Actions\HandleTwilioCallStatusAction;
use Twilio\Actions\HandleTwilioRecordingStatusAction;
use Twilio\Support\TwilioPayload;

class TwilioVoiceWebhookController extends Controller
{
    public function inbound(Request $request, HandleInboundTwilioCallAction $action): Response
    {
        $response = $action->handle(TwilioPayload::fromRequest($request));

        return response((string) $response, Response::HTTP_OK)
            ->header('Content-Type', 'text/xml');
    }

    public function status(Request $request, HandleTwilioCallStatusAction $action): Response
    {
        $action->handle(TwilioPayload::fromRequest($request));

        return response()->noContent();
    }

    public function recording(Request $request, HandleTwilioRecordingStatusAction $action): Response
    {
        $action->handle(TwilioPayload::fromRequest($request));

        return response()->noContent();
    }
}
