<?php

declare(strict_types=1);

namespace Twilio\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Twilio\Actions\DownloadTwilioMediaAction;
use Twilio\Http\Controllers\Concerns\HandlesTwilioApiExceptions;
use Twilio\Http\Controllers\Concerns\SerializesTwilioModels;
use Twilio\Models\TwilioMedia;

class TwilioApiMediaController extends Controller
{
    use HandlesTwilioApiExceptions;
    use SerializesTwilioModels;

    public function index(): JsonResponse
    {
        $mediaItems = TwilioMedia::with('message')->latest()->paginate(25);

        return response()->json([
            'data' => $mediaItems->getCollection()
                ->map(fn (TwilioMedia $media): array => $this->mediaPayload($media))
                ->values(),
            'meta' => [
                'current_page' => $mediaItems->currentPage(),
                'last_page' => $mediaItems->lastPage(),
                'total' => $mediaItems->total(),
            ],
        ]);
    }

    public function download(TwilioMedia $media, DownloadTwilioMediaAction $action): JsonResponse
    {
        return $this->respondWithTwilioHandling(fn (): JsonResponse => response()->json([
            'message' => __('twilio_admin.flash.media_downloaded'),
            'data' => $this->mediaPayload($action->handle($media)),
        ]));
    }
}
