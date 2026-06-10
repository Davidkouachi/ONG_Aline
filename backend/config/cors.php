<?php

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie'],
	'allowed_methods' => ['*'],
	'allowed_origins' => [
        'http://localhost:5173',
        'http://127.0.0.1:5173',
        'http://192.168.1.64:5173',
        'http://192.168.1.65:5173',
        'http://192.168.1.66:5173'
    ],
	'allowed_headers' => ['*'],
	'supports_credentials' => true,
];
