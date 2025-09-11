<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Di sini Anda dapat mengatur pengaturan untuk berbagi sumber daya lintas-asal
    | atau "CORS". Ini menentukan operasi lintas-asal apa yang dapat dieksekusi
    | di browser web. Anda bebas menyesuaikan pengaturan ini sesuai kebutuhan.
    |
    | Untuk mempelajari lebih lanjut: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    'paths' => ['api/*'],

    'allowed_methods' => ['*'],

    // Atur URL frontend Next.js Anda di sini
    'allowed_origins' => ['http://localhost:3000'],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
