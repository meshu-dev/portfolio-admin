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
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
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

    'google' => [
        'recaptcha' => [
            'verify_url' => env('GOOGLE_RECAPTCHA_VERIFY_URL'),
            'secret_key' => env('GOOGLE_RECAPTCHA_SECRET_KEY'),
            'error_messages' => [
                'invalid-input-response' => 'Submitted token is invalid',
                'browser-error' => 'Could not connect to the verify site',
                'default' => 'Verification for token has failed'
            ]
        ],
        'youtube' => [
            'api_key' => env('GOOGLE_YOUTUBE_API_KEY'),
            'channel_handle' => env('GOOGLE_YOUTUBE_CHANNEL_HANDLE', '@Mesh-Pro'),
            'api_url' => 'https://www.googleapis.com/youtube/v3',
        ],
    ],

    'cloudflare' => [
        'turnstile' => [
            'verify_url' => env('CLOUDFLARE_TURNSTILE_VERIFY_URL'),
            'secret_key' => env('CLOUDFLARE_TURNSTILE_SECRET_KEY'),
            'error_messages' => [
                'invalid-input-response' => 'Submitted token is invalid',
                'browser-error' => 'Could not connect to the verify site',
                'default' => 'Verification for token has failed'
            ],
        ]
    ],

    'github' => [
        'api_url' => 'https://api.github.com',
        // A fine-grained token with "Actions: read and write" on the repositories below
        'deploy_token' => env('GITHUB_DEPLOY_TOKEN'),
        // The public sites that can be deployed from the admin, keyed by site
        'sites' => [
            'portfolio' => [
                'repository' => env('GITHUB_PORTFOLIO_REPOSITORY', 'meshu-dev/portfolio'),
                'workflow'   => env('GITHUB_PORTFOLIO_WORKFLOW', 'deploy.yml'),
                'ref'        => env('GITHUB_PORTFOLIO_REF', 'main'),
            ],
            'cv' => [
                'repository' => env('GITHUB_CV_REPOSITORY', 'meshu-dev/cv'),
                'workflow'   => env('GITHUB_CV_WORKFLOW', 'deploy.yml'),
                'ref'        => env('GITHUB_CV_REF', 'main'),
            ],
        ],
    ],
];
