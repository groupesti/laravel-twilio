<?php

declare(strict_types=1);

namespace Twilio\Actions;

use Illuminate\Support\Carbon;
use Twilio\Models\TwilioConversation;

final class FindOrCreateTwilioConversationAction
{
    public function handle(string $contactPhone, string $twilioNumber, string $channel): TwilioConversation
    {
        $conversation = TwilioConversation::firstOrCreate(
            [
                'contact_phone' => $contactPhone,
                'twilio_number' => $twilioNumber,
                'channel' => $channel,
            ],
            [
                'last_message_at' => Carbon::now(),
            ],
        );

        $conversation->forceFill(['last_message_at' => Carbon::now()])->save();

        return $conversation;
    }
}
