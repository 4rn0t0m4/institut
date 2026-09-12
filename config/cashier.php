<?php

return [
    'key' => env('STRIPE_KEY'),
    'secret' => env('STRIPE_SECRET'),
    'webhook' => [
        'secret' => env('STRIPE_WEBHOOK_SECRET'),
    ],

    // Configuration des moyens de paiement à utiliser explicitement.
    // Le compte porte plusieurs configurations marquées « par défaut », ce qui
    // rend le choix automatique de Stripe indéterministe. On épingle donc
    // celle qui doit s'appliquer au tunnel de commande.
    'payment_method_configuration' => env('STRIPE_PAYMENT_METHOD_CONFIGURATION'),
];
