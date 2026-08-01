<?php

declare(strict_types=1);

namespace Twilio\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller;
use Twilio\Actions\UpdateTwilioConfigAction;
use Twilio\Http\Requests\UpdateTwilioConfigRequest;
use Twilio\Models\TwilioConfig;

class TwilioAdminConfigController extends Controller
{
    public function edit(): View
    {
        return view('apps.twilio.config', [
            'config' => TwilioConfig::active() ?? new TwilioConfig([
                'name' => 'Default',
                'default_voice_locale' => 'fr-CA',
                'recording_mode' => 'record-from-answer-dual',
                'validate_signature' => true,
                'is_active' => true,
            ]),
        ]);
    }

    public function update(UpdateTwilioConfigRequest $request, UpdateTwilioConfigAction $action): RedirectResponse
    {
        $action->handle($request->validated());

        return redirect()
            ->route('admin.twilio.config.edit')
            ->with('status', __('twilio_admin.flash.config_saved'));
    }
}
