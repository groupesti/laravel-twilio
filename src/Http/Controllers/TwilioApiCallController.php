<?php

declare(strict_types=1);

namespace Twilio\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Twilio\Actions\StartTwilioVoiceCallAction;
use Twilio\DTOs\VoiceCallData;
use Twilio\Http\Controllers\Concerns\HandlesTwilioApiExceptions;
use Twilio\Http\Controllers\Concerns\SerializesTwilioModels;
use Twilio\Http\Requests\StartTwilioCallRequest;
use Twilio\Models\TwilioCall;
use Twilio\Services\TwilioConfigResolver;
use Twilio\Services\TwilioStatusPresenter;

class TwilioApiCallController extends Controller
{
    use HandlesTwilioApiExceptions;
    use SerializesTwilioModels;

    public function index(TwilioStatusPresenter $presenter): JsonResponse
    {
        $calls = TwilioCall::latest()->paginate(25);

        return response()->json([
            'data' => $calls->getCollection()
                ->map(fn (TwilioCall $call): array => $this->callPayload($call, $presenter))
                ->values(),
            'meta' => [
                'current_page' => $calls->currentPage(),
                'last_page' => $calls->lastPage(),
                'total' => $calls->total(),
            ],
        ]);
    }

    public function store(
        StartTwilioCallRequest $request,
        StartTwilioVoiceCallAction $action,
        TwilioConfigResolver $config,
        TwilioStatusPresenter $presenter,
    ): JsonResponse {
        return $this->respondWithTwilioHandling(function () use ($request, $action, $config, $presenter): JsonResponse {
            $validated = $request->validated();
            $call = $action->handle(new VoiceCallData(
                to: $validated['to'],
                message: $validated['message'] ?: $config->defaultVoiceMessage(),
                locale: $validated['locale'],
                mode: $validated['mode'],
                agentPhone: $validated['agent_phone'] ?? null,
            ));

            return response()->json([
                'message' => __('twilio_admin.flash.call_started'),
                'data' => $this->callPayload($call, $presenter),
            ], 201);
        });
    }
}
