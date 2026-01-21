<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    'paths' => ['api/*'], // ONLY api/* for JWT
    
    'allowed_methods' => ['*'],
    
    // Add both localhost and 127.0.0.1 for React development
    'allowed_origins' => [
        'http://localhost:3000',
        'http://127.0.0.1:3000',
        'https://grocercartlive.netlify.app'
    ],
    
    'allowed_origins_patterns' => [],
    
    'allowed_headers' => [
        'Content-Type',
        'X-Requested-With',
        'Authorization', // IMPORTANT for JWT
        'Accept',
        'X-CSRF-TOKEN',
    ],
    
    'exposed_headers' => [
        'Authorization', // Expose Authorization header
    ],
    
    'max_age' => 0,
    
    'supports_credentials' => false, // Should be false for JWT
];