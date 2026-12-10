<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Explicit allowlist of origins permitted to make cross-origin requests
    | to this API. Local dev is hardcoded; deployed frontends come from the
    | CORS_EXTRA_ORIGINS env var — no wildcard, no pattern matching. See CORS-01.
    |
    | supports_credentials is enabled so the allowlisted frontends may send
    | and receive the httpOnly auth cookie cross-origin (CORS-02). This is
    | safe only because the allowlist above stays exact-origin literals with
    | no wildcard or pattern matching — widening it while credentials are on
    | would let any matching host read authenticated responses.
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => [
        'http://localhost:5173',
        // Deployed frontends (e.g. the AWS Amplify URL): exact origins, comma-separated.
        ...array_filter(array_map('trim', explode(',', (string) env('CORS_EXTRA_ORIGINS', '')))),
    ],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => true,

];
