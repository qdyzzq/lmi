<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | The public statistics API is used only by this site's own pages, so other
    | websites may not read it from a visitor's browser (VAPT 13 Dec 2026).
    | Laravel's default allowed every origin ('*').
    |
    | To let another site use the API, list its origin in CORS_ALLOWED_ORIGINS
    | (comma-separated, e.g. "https://lmi.dole11portal.org,https://other.example").
    | When unset, only APP_URL is allowed.
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => array_values(array_filter(array_map(
        fn ($origin) => rtrim(trim($origin), '/'),
        explode(',', (string) env('CORS_ALLOWED_ORIGINS', env('APP_URL', '')))
    ))),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
