<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cloudflare Turnstile
    |--------------------------------------------------------------------------
    |
    | Control whether Turnstile verification is required on Filament login
    | pages for both Hotel and Restaurant admin panels.
    |
    */

    'enabled' => env('TURNSTILE_ENABLED', true),

    'site_key' => env('TURNSTILE_SITE_KEY'),

    'secret_key' => env('TURNSTILE_SECRET_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Turnstile Verification Endpoint
    |--------------------------------------------------------------------------
    |
    | Cloudflare's official siteverify endpoint used to validate the
    | turnstile_response token received from the frontend.
    |
    */

    'verify_url' => 'https://challenges.cloudflare.com/turnstile/v0/siteverify',

];
