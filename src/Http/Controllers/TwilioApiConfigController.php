<?php

declare(strict_types=1);

namespace Twilio\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Twilio\Actions\UpdateTwilioConfigAction;
use Twilio\Http\Controllers\Concerns\HandlesTwilioApiExceptions;
use Twilio\Http\Controllers\Concerns\SerializesTwilioModels;
use Twilio\Http\Requests\UpdateTwilioConfigRequest;
use Twilio\Models\TwilioConfig;

class TwilioApiConfigController extends Controller
{
    use HandlesTwilioApiExceptions;
    use SerializesTwilioModels;

    public function show(): JsonResponse
    {
        return response()->json([
            'config' => $this->configPayload(TwilioConfig::active()),
        ]);
    }

    public function update(UpdateTwilioConfigRequest $request, UpdateTwilioConfigAction $action): JsonResponse
    {
        return $this->respondWithTwilioHandling(function () use ($request, $action): JsonResponse {
            $config = $action->handle($request->validated());

            return response()->json([
                'message' => __('twilio_admin.flash.config_saved'),
                'config' => $this->configPayload($config),
            ]);
        });
    }
}
