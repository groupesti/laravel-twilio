<?php

declare(strict_types=1);

return [

    'errors' => [
        'module_error' => 'A Twilio error occurred.',
        'unexpected' => 'An unexpected error occurred while processing the Twilio request.',
        'missing_credentials' => 'Twilio credentials are not configured.',
        'missing_sender' => 'The Twilio sender number is not configured.',
        'message_failed' => 'Sending the Twilio message failed.',
        'call_failed' => 'The Twilio call failed.',
        'media_download_failed' => 'Downloading the Twilio media failed.',
        'invalid_signature' => 'Invalid Twilio signature.',
    ],

    'totp' => [
        'message' => 'Your verification code is :code.',
    ],
];
