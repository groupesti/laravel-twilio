<?php

declare(strict_types=1);

namespace Twilio\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Twilio\Actions\GenerateTwilioTotpAction;
use Twilio\Actions\VerifyTwilioTotpAction;
use Twilio\DTOs\GenerateTotpData;
use Twilio\Http\Controllers\Concerns\HandlesTwilioApiExceptions;
use Twilio\Http\Requests\GenerateTwilioTotpRequest;
use Twilio\Http\Requests\VerifyTwilioTotpRequest;
use Twilio\Models\TwilioTotp;

class TwilioApiTotpController extends Controller
{
    use HandlesTwilioApiExceptions;

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => TwilioTotp::latest()
                ->limit(50)
                ->get()
                ->map(fn (TwilioTotp $totp): array => $this->payload($totp))
                ->values(),
        ]);
    }

    public function store(GenerateTwilioTotpRequest $request, GenerateTwilioTotpAction $action): JsonResponse
    {
        return $this->respondWithTwilioHandling(function () use ($request, $action): JsonResponse {
            $validated = $request->validated();
            $result = $action->handle(new GenerateTotpData(
                phone: $validated['phone'],
                send: (bool) ($validated['send'] ?? false),
                channel: $validated['channel'] ?? 'sms',
            ));

            return response()->json([
                'message' => __('twilio_admin.flash.totp_generated'),
                'data' => array_merge($this->payload($result['totp']), [
                    'code' => $result['code'],
                ]),
            ], 201);
        });
    }

    public function verify(VerifyTwilioTotpRequest $request, VerifyTwilioTotpAction $action): JsonResponse
    {
        return $this->respondWithTwilioHandling(function () use ($request, $action): JsonResponse {
            $validated = $request->validated();
            $totp = $action->handle($validated['phone'], $validated['code']);

            return response()->json([
                'verified' => $totp !== null,
                'message' => $totp !== null
                    ? __('twilio_admin.flash.totp_verified')
                    : __('twilio_admin.flash.totp_invalid'),
                'data' => $totp !== null ? $this->payload($totp) : null,
            ], $totp !== null ? 200 : 422);
        });
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(TwilioTotp $totp): array
    {
        return [
            'id' => $totp->id,
            'phone' => $totp->phone,
            'length' => $totp->length,
            'channel' => $totp->channel,
            'status' => $totp->status,
            'expires_at' => $totp->expires_at?->toDateTimeString(),
            'sent_at' => $totp->sent_at?->toDateTimeString(),
            'verified_at' => $totp->verified_at?->toDateTimeString(),
            'created_at' => $totp->created_at?->toDateTimeString(),
        ];
    }
}
