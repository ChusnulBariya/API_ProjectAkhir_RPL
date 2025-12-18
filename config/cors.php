<?php

return [

    // route mana saja yang kena CORS
    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    // izinkan semua metode (GET, POST, PUT, DELETE, OPTIONS, dll)
    'allowed_methods' => ['*'],

    // asal frontend kamu: Vite di 5173
    'allowed_origins' => [
        'http://localhost:5173',
        'http://127.0.0.1:5173',
    ],

    // boleh semua header
    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    // kalau kamu pakai cookie + Sanctum SPA: true
    // tapi sekarang kamu pakai Bearer Token, jadi false juga aman
    'supports_credentials' => false,
];
