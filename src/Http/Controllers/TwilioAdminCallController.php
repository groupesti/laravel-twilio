<?php

declare(strict_types=1);

namespace Twilio\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller;
use Twilio\Actions\StartTwilioVoiceCallAction;
use Twilio\DTOs\VoiceCallData;
use Twilio\Http\Requests\StartTwilioCallRequest;
use Twilio\Models\TwilioCall;
use Twilio\Services\TwilioConfigResolver;

class TwilioAdminCallController extends Controller
{
    public function index(): View
    {
        return view('apps.twilio.calls', [
            'calls' => TwilioCall::latest()->paginate(25),
        ]);
    }

    public function store(
        StartTwilioCallRequest $request,
        StartTwilioVoiceCallAction $action,
        TwilioConfigResolver $config,
    ): RedirectResponse {
        $validated = $request->validated();
        $message = $validated['message'] ?: $config->defaultVoiceMessage();

        $action->handle(new VoiceCallData(
            to: $validated['to'],
            message: $message,
            locale: $validated['locale'],
            mode: $validated['mode'],
            agentPhone: $validated['agent_phone'] ?? null,
        ));

        return redirect()
            ->route('admin.twilio.calls.index')
            ->with('status', __('twilio_admin.flash.call_started'));
    }
}
