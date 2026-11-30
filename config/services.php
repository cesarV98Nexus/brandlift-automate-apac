<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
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

    /*
    |--------------------------------------------------------------------------
    | Campaign Manager 360 (DFA Reporting API v5)
    |--------------------------------------------------------------------------
    |
    | Configuration for the CM360 API integration.
    | Access token should be obtained via OAuth2 flow.
    | Required scope: https://www.googleapis.com/auth/dfatrafficking
    |
    */
    /*
    |--------------------------------------------------------------------------
    | Google Workspace (Drive & Sheets)
    |--------------------------------------------------------------------------
    |
    | Root Drive folder where a subfolder per market is created and the Sheet
    | duplicated for every study's responses (must have a "Respuestas" tab).
    | Override them in local environments to work against a test Drive.
    |
    */
    'google_workspace' => [
        'root_folder_id' => env('GOOGLE_DRIVE_ROOT_FOLDER_ID', '1OIeg01OAC5SsBW4i5XQqtGUCrs6eAj_p'),
        'template_sheet_id' => env('GOOGLE_TEMPLATE_SHEET_ID', '1RySKN476EmsnP--y9i8IP_PmkcoYHShDMNvackUh_Pc'),
    ],

    'cm360' => [
        'access_token' => env('CM360_ACCESS_TOKEN'),
        'client_id' => env('CM360_CLIENT_ID'),
        'client_secret' => env('CM360_CLIENT_SECRET'),
        'refresh_token' => env('CM360_REFRESH_TOKEN'),
        'credentials_path' => env('CM360_CREDENTIALS_PATH'),
    ],

];
