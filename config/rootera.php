<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Rootera Plumbing Centralized Contact & Corporate Identity
    |--------------------------------------------------------------------------
    | Single source of truth for WhatsApp links, tel: URIs, JSON-LD telephone,
    | and display numbers across all public views, schemas, and resolvers.
    */
    'whatsapp_number' => env('ROOTERA_WHATSAPP_NUMBER', '6281385404000'),
    'telephone' => env('ROOTERA_TELEPHONE', '+6281385404000'),
    'display_phone' => env('ROOTERA_DISPLAY_PHONE', '0813-8540-4000'),
    'display_phone_intl' => env('ROOTERA_DISPLAY_PHONE_INTL', '+62 813-8540-4000'),
    'email' => env('ROOTERA_EMAIL', 'info@rooteraplumbing.id'),
    'company_name' => 'PT Jawa Jaya Group',
];
