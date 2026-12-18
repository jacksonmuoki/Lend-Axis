
<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    /*
    |--------------------------------------------------------------------------
    | FinoQ Integration
    |--------------------------------------------------------------------------
    */

    'finoq' => [
        'base_url' => env('FINOQ_BASE_URL', 'https://api.finoq.africa'),
        'username' => env('FINOQ_API_USERNAME'),
        'password' => env('FINOQ_API_PASSWORD'),
        'webhook_secret' => env('FINOQ_WEBHOOK_SECRET'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Safaricom Daraja Integration
    |--------------------------------------------------------------------------
    */

    'daraja' => [

        'environment' => env('DARAJA_ENVIRONMENT', 'sandbox'),

        'base_url' => env(
            'DARAJA_BASE_URL',
            'https://sandbox.safaricom.co.ke'
        ),

        'consumer_key' => env('DARAJA_CONSUMER_KEY'),
        'consumer_secret' => env('DARAJA_CONSUMER_SECRET'),

        /*
         * Main business shortcode (STK Push).
         */
        'shortcode' => env('DARAJA_SHORTCODE'),

        /*
         * Separate C2B registration shortcode.
         */
        'c2b_shortcode' => env(
            'DARAJA_C2B_SHORTCODE',
            '600989'
        ),

        /*
         * B2C Party A.
         */
        'party_a' => env('DARAJA_PARTY_A'),

        'initiator_name' => env('DARAJA_INITIATOR_NAME'),

        'security_credential' => env('DARAJA_SECURITY_CREDENTIAL'),

        'command_id' => env(
            'DARAJA_COMMAND_ID',
            'BusinessPayment'
        ),

        /*
         * C2B Configuration
         */
        'c2b_response_type' => env(
            'DARAJA_C2B_RESPONSE_TYPE',
            'Cancelled'
        ),

        'validation_url' => env('DARAJA_VALIDATION_URL'),

        'confirmation_url' => env('DARAJA_CONFIRMATION_URL'),

        /*
         * B2C Callback URLs
         */
        'result_url' => env('DARAJA_RESULT_URL'),

        'timeout_url' => env('DARAJA_TIMEOUT_URL'),
    ],

    /*
    |--------------------------------------------------------------------------
    | AWS SES
    |--------------------------------------------------------------------------
    */

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Slack
    |--------------------------------------------------------------------------
    */

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
