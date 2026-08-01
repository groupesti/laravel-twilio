<?php

declare(strict_types=1);

namespace Twilio\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Twilio\Actions\SendTwilioMessageAction;
use Twilio\DTOs\SendMessageData;
use Twilio\Http\Controllers\Concerns\HandlesTwilioApiExceptions;
use Twilio\Http\Controllers\Concerns\SerializesTwilioModels;
use Twilio\Http\Requests\SendTwilioMessageRequest;
use Twilio\Models\TwilioMessage;
use Twilio\Services\TwilioStatusPresenter;

class TwilioApiMessageController extends Controller
{
    use HandlesTwilioApiExceptions;
    use SerializesTwilioModels;

    public function index(TwilioStatusPresenter $presenter): JsonResponse
    {
        $messages = TwilioMessage::with('media', 'conversation')->latest()->paginate(25);

        return response()->json([
            'data' => $messages->getCollection()
                ->map(fn (TwilioMessage $message): array => $this->messagePayload($message, $presenter))
                ->values(),
            'meta' => [
                'current_page' => $messages->currentPage(),
                'last_page' => $messages->lastPage(),
                'total' => $messages->total(),
            ],
        ]);
    }

    public function store(SendTwilioMessageRequest $request, SendTwilioMessageAction $action, TwilioStatusPresenter $presenter): JsonResponse
    {
        return $this->respondWithTwilioHandling(function () use ($request, $action, $presenter): JsonResponse {
            $validated = $request->validated();
            $message = $action->handle(new SendMessageData(
                to: $validated['to'],
                body: $validated['body'],
                mediaUrls: $request->mediaUrls(),
            ));

            return response()->json([
                'message' => __('twilio_admin.flash.message_sent'),
                'data' => $this->messagePayload($message->load('media'), $presenter),
            ], 201);
        });
    }
}
