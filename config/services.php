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
        'scheme' => 'https',
    ],
    
    'portfolio' => [
        'token' => env('PORTFOLIO_API_TOKEN')
        ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

'clickpesa' => [
    'base_url'  => env('CLICKPESA_BASE_URL', 'https://api.clickpesa.com'),
    'client_id' => env('CLICKPESA_CLIENT_ID'),
    'api_key'   => env('CLICKPESA_API_KEY'),
    'checksum_key' => env('CLICKPESA_CHECKSUM_KEY'),
],

];
