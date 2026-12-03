<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'facebook' => [
        'client_id' => '1757489921289914', //Facebook API
        'client_secret' => '831739cc037eb8c5f0fbb58e75f620a5', //Facebook Secret
        'redirect' => 'https://punnyamtemplesuite.in/login/facebook/callback',
     ],

     'twitter' => [
        'client_id' => '',
        'client_secret' => '',
        'redirect' => 'https://punnyamtemplesuite.in/login/twitter/callback',
     ],

     'google' => [
        'client_id' => '',
        'client_secret' => '',
        'redirect' => 'https://punnyamtemplesuite.in/login/google/callback',
     ],

];
