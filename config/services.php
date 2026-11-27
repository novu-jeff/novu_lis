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

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'cms' => [
        'api_url' => env('CMS_API_URL', 'https://cms-staging-app.novulutions.com/api'),
        'internal_api_token' => env('CMS_INTERNAL_API_TOKEN'),
        'cms_url' => env('CMS_SECRETARY_DOCUMENTS_URL', 'https://cms-staging-app.novulutions.com/secretary/documents'),
    ],

    'organization_settings' => [
        'url' => env('CMS_ORG_SETTINGS_URL'),
        'token' => env('CMS_ORG_SETTINGS_TOKEN'),
    ],

];
