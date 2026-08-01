<?php

declare(strict_types=1);

return [

    'flash' => [
        'message_sent' => 'Message envoyé.',
        'call_started' => 'Appel lancé.',
        'media_downloaded' => 'Média téléchargé.',
        'config_saved' => 'Configuration Twilio enregistrée.',
        'totp_generated' => 'Code de vérification envoyé.',
        'totp_verified' => 'Code de vérification validé.',
        'totp_invalid' => 'Code de vérification invalide ou expiré.',
    ],

    'statuses' => [
        'unknown' => 'Inconnu',

        // Messages
        'accepted' => 'Accepté',
        'queued' => 'En file d\'attente',
        'sending' => 'En cours d\'envoi',
        'sent' => 'Envoyé',
        'receiving' => 'En cours de réception',
        'received' => 'Reçu',
        'delivered' => 'Livré',
        'undelivered' => 'Non livré',
        'read' => 'Lu',

        // Appels
        'ringing' => 'Sonnerie',
        'in_progress' => 'En cours',
        'completed' => 'Terminé',
        'busy' => 'Occupé',
        'no_answer' => 'Sans réponse',
        'canceled' => 'Annulé',

        // TOTP
        'generated' => 'Généré',
        'verified' => 'Vérifié',
        'expired' => 'Expiré',

        // Commun
        'failed' => 'Échec',
    ],
];
