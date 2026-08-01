<?php

declare(strict_types=1);

return [

    'flash' => [
        'message_sent' => 'Message sent.',
        'call_started' => 'Call started.',
        'media_downloaded' => 'Media downloaded.',
        'config_saved' => 'Twilio configuration saved.',
        'totp_generated' => 'Verification code sent.',
        'totp_verified' => 'Verification code validated.',
        'totp_invalid' => 'Invalid or expired verification code.',
    ],

    'statuses' => [
        'unknown' => 'Unknown',

        // Messages
        'accepted' => 'Accepted',
        'queued' => 'Queued',
        'sending' => 'Sending',
        'sent' => 'Sent',
        'receiving' => 'Receiving',
        'received' => 'Received',
        'delivered' => 'Delivered',
        'undelivered' => 'Undelivered',
        'read' => 'Read',

        // Calls
        'ringing' => 'Ringing',
        'in_progress' => 'In progress',
        'completed' => 'Completed',
        'busy' => 'Busy',
        'no_answer' => 'No answer',
        'canceled' => 'Canceled',

        // TOTP
        'generated' => 'Generated',
        'verified' => 'Verified',
        'expired' => 'Expired',

        // Common
        'failed' => 'Failed',
    ],
];
