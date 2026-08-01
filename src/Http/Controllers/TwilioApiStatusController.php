<?php

declare(strict_types=1);

namespace Twilio\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Twilio\Http\Controllers\Concerns\SerializesTwilioModels;
use Twilio\Models\TwilioStatus;

class TwilioApiStatusController extends Controller
{
    use SerializesTwilioModels;

    public function __invoke(): JsonResponse
    {
        return response()->json([
            'data' => TwilioStatus::query()
                ->orderBy('type')
                ->orderBy('sort_order')
                ->get()
                ->map(fn (TwilioStatus $status): array => $this->statusPayload($status))
                ->values(),
        ]);
    }
}
