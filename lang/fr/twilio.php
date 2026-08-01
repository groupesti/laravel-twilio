<?php

declare(strict_types=1);

return [

    'errors' => [
        'module_error' => 'Une erreur Twilio est survenue.',
        'unexpected' => 'Une erreur inattendue est survenue lors du traitement de la requête Twilio.',
        'missing_credentials' => 'Les identifiants Twilio ne sont pas configurés.',
        'missing_sender' => 'Le numéro expéditeur Twilio n\'est pas configuré.',
        'message_failed' => 'L\'envoi du message Twilio a échoué.',
        'call_failed' => 'L\'appel Twilio a échoué.',
        'media_download_failed' => 'Le téléchargement du média Twilio a échoué.',
        'invalid_signature' => 'Signature Twilio invalide.',
    ],

    'totp' => [
        'message' => 'Votre code de vérification est :code.',
    ],
];
