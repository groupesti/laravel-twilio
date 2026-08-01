<?php

declare(strict_types=1);

namespace Twilio\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller;
use Twilio\Actions\SendTwilioMessageAction;
use Twilio\DTOs\SendMessageData;
use Twilio\Http\Requests\SendTwilioMessageRequest;
use Twilio\Models\TwilioMessage;

class TwilioAdminMessageController extends Controller
{
    public function index(): View
    {
        return view('apps.twilio.messages', [
            'messages' => TwilioMessage::with('media', 'conversation')->latest()->paginate(25),
        ]);
    }

    public function store(SendTwilioMessageRequest $request, SendTwilioMessageAction $action): RedirectResponse
    {
        $validated = $request->validated();

        $action->handle(new SendMessageData(
            to: $validated['to'],
            body: $validated['body'],
            mediaUrls: $request->mediaUrls(),
        ));

        return redirect()
            ->route('admin.twilio.messages.index')
            ->with('status', __('twilio_admin.flash.message_sent'));
    }
}
