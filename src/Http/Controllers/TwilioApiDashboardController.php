<?php

declare(strict_types=1);

namespace Twilio\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Twilio\Actions\BuildTwilioDashboardDataAction;
use Twilio\Http\Controllers\Concerns\HandlesTwilioApiExceptions;
use Twilio\Http\Controllers\Concerns\SerializesTwilioModels;
use Twilio\Services\TwilioStatusPresenter;

class TwilioApiDashboardController extends Controller
{
    use HandlesTwilioApiExceptions;
    use SerializesTwilioModels;

    public function __invoke(BuildTwilioDashboardDataAction $action, TwilioStatusPresenter $presenter): JsonResponse
    {
        return $this->respondWithTwilioHandling(function () use ($action, $presenter): JsonResponse {
            $data = $action->handle();

            return response()->json([
                'config' => $this->configPayload($data['config']),
                'counts' => [
                    'messages' => $data['messageCount'],
                    'inbound' => $data['inboundCount'],
                    'outbound' => $data['outboundCount'],
                    'calls' => $data['callCount'],
                    'media' => $data['mediaCount'],
                    'statuses' => $data['statusCount'],
                ],
                'latest_messages' => $data['latestMessages']
                    ->map(fn ($message): array => $this->messagePayload($message, $presenter))
                    ->values(),
                'latest_calls' => $data['latestCalls']
                    ->map(fn ($call): array => $this->callPayload($call, $presenter))
                    ->values(),
            ]);
        });
    }
}
