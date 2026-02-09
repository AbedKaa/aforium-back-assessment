<?php

return [
    'base_url' => env('API_BASE_URL', 'https://rickandmortyapi.com/api'),
    'timeout' => env('API_TIMEOUT', 5),
    'cache_ttl' => env('API_CACHE_TTL', 600),
];
