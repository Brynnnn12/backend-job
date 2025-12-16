<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    */

    // Izinkan semua path API
    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    // Izinkan semua method (GET, POST, PUT, DELETE, dll)
    'allowed_methods' => ['*'],

    // PENTING: Izinkan asal request dari Frontend kamu
    'allowed_origins' => ['*'],

    'allowed_origins_patterns' => [],

    // PENTING: Izinkan semua Header (termasuk Authorization)
    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    // PENTING: Set true karena kamu main cookie/token
    'supports_credentials' => true,

];
