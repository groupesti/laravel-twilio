<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Identifiants du compte
    |--------------------------------------------------------------------------
    |
    | Ces valeurs servent de repli : TwilioConfigResolver privilégie toujours
    | l'enregistrement TwilioConfig actif en base de données.
    |
    */

    'account_sid' => env('TWILIO_ACCOUNT_SID', ''),
    'auth_token' => env('TWILIO_AUTH_TOKEN', ''),
    'from_number' => env('TWILIO_FROM_NUMBER', ''),
    'messaging_service_sid' => env('TWILIO_MESSAGING_SERVICE_SID', ''),
    'validate_signature' => env('TWILIO_VALIDATE_SIGNATURE', true),

    /*
    |--------------------------------------------------------------------------
    | Voix
    |--------------------------------------------------------------------------
    */

    'voice' => [
        'default_locale' => env('TWILIO_VOICE_LOCALE', 'fr-CA'),
        'default_message' => env('TWILIO_VOICE_MESSAGE', 'Votre appel est en cours de traitement.'),
        'inbound_message' => env('TWILIO_VOICE_INBOUND_MESSAGE', 'Bienvenue. Un agent va vous répondre.'),
        'recording_enabled' => env('TWILIO_RECORDING_ENABLED', false),
        'default_agent_phone' => env('TWILIO_DEFAULT_AGENT_PHONE', ''),
    ],

    /*
    |--------------------------------------------------------------------------
    | Codes à usage unique (TOTP)
    |--------------------------------------------------------------------------
    |
    | « ttl » est exprimé en secondes ; le resolver le convertit en minutes.
    | « message_key » est la clé de traduction du SMS contenant le code.
    |
    */

    'totp' => [
        'length' => env('TWILIO_TOTP_LENGTH', 6),
        'ttl' => env('TWILIO_TOTP_TTL', 300),
        'channel' => env('TWILIO_TOTP_CHANNEL', 'sms'),
        'message_key' => env('TWILIO_TOTP_MESSAGE_KEY', 'twilio.totp.message'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Conférence
    |--------------------------------------------------------------------------
    */

    'conference' => [
        'enabled' => env('TWILIO_CONFERENCE_ENABLED', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Stockage des médias
    |--------------------------------------------------------------------------
    |
    | Disque et préfixe de chemin utilisés par DownloadTwilioMediaAction.
    |
    */

    'media' => [
        'disk' => env('TWILIO_MEDIA_DISK', 'public'),
        'path' => env('TWILIO_MEDIA_PATH', 'twilio/media'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Routes
    |--------------------------------------------------------------------------
    |
    | Les routes web sont désactivées par défaut : elles rendent les vues
    | « apps.twilio.* » qui doivent être fournies par l'application hôte.
    |
    */

    'routes' => [
        'webhooks' => [
            'enabled' => env('TWILIO_ROUTES_WEBHOOKS', true),
            'prefix' => env('TWILIO_ROUTES_WEBHOOKS_PREFIX', 'twilio'),
            'middleware' => ['twilio.audit', 'twilio.signature'],
        ],
        'api' => [
            'enabled' => env('TWILIO_ROUTES_API', true),
            'prefix' => env('TWILIO_ROUTES_API_PREFIX', 'api'),
            'middleware' => ['api'],
        ],
        'web' => [
            'enabled' => env('TWILIO_ROUTES_WEB', false),
        ],
    ],
];
