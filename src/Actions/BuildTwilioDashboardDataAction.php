<?php

declare(strict_types=1);

namespace Twilio\Actions;

use Twilio\Models\TwilioCall;
use Twilio\Models\TwilioConfig;
use Twilio\Models\TwilioMedia;
use Twilio\Models\TwilioMessage;
use Twilio\Models\TwilioStatus;

final class BuildTwilioDashboardDataAction
{
    /**
     * @return array<string, mixed>
     */
    public function handle(): array
    {
        return [
            'config' => TwilioConfig::active(),
            'messageCount' => TwilioMessage::count(),
            'inboundCount' => TwilioMessage::where('direction', 'inbound')->count(),
            'outboundCount' => TwilioMessage::where('direction', 'outbound')->count(),
            'callCount' => TwilioCall::count(),
            'mediaCount' => TwilioMedia::count(),
            'statusCount' => TwilioStatus::count(),
            'latestMessages' => TwilioMessage::with('media')->latest()->limit(8)->get(),
            'latestCalls' => TwilioCall::latest()->limit(8)->get(),
        ];
    }
}
