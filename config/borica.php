<?php
return [
    'url' => env('BORICA_URL', 'https://3dsgate-dev.borica.bg/cgi-bin/cgi_link'),
    'terminal_id' => env('BORICA_TERMINAL_ID', ''),
    'private_key_file' => env('BORICA_PRIVATE_KEY_FILE', ''),
    'private_key_password' => env('BORICA_PRIVATE_KEY_PASSWORD' ,''),
    'public_certificate' => env('BORICA_PUBLIC_CERT', ''),
    'use_key_file_reader' => env('BORICA_USE_KEY_FILE_READER', true),
    'debug' => env('APP_DEBUG', false),
    'currency' => env('BORICA_CURRENCY', 'EUR'),
    'merch_url' => env('BORICA_MERCH_URL', 'https://buybest.bg'),
    'merchant_id' => env('BORICA_MERCHANT_ID', null),
    'country' => env('BORICA_COUNTRY', 'BG'),
    'merchant_name' => env('BORICA_MERCHANT_NAME', null)
];
