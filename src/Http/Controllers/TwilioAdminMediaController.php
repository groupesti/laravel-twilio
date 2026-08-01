<?php

declare(strict_types=1);

namespace Twilio\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Twilio\Actions\DownloadTwilioMediaAction;
use Twilio\Models\TwilioMedia;

class TwilioAdminMediaController extends Controller
{
    public function index(): View
    {
        return view('apps.twilio.media', [
            'mediaItems' => TwilioMedia::with('message')->latest()->paginate(25),
        ]);
    }

    public function download(TwilioMedia $media, DownloadTwilioMediaAction $action): RedirectResponse
    {
        $action->handle($media);

        return redirect()
            ->route('admin.twilio.media.index')
            ->with('status', __('twilio_admin.flash.media_downloaded'));
    }

    public function file(TwilioMedia $media): StreamedResponse
    {
        abort_if($media->disk === null || $media->local_path === null, 404);

        return Storage::disk($media->disk)->download($media->local_path);
    }
}
