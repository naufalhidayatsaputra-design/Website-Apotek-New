<?php

/*
| Data bisnis apotek. Semua nilai dibaca dari .env dan sengaja kosong secara
| default: halaman publik hanya menampilkan data yang sudah diisi pemilik.
*/

return [
    'name' => env('APOTEK_NAME', env('APP_NAME', 'Website Apotek')),
    'address' => env('APOTEK_ADDRESS'),
    'phone' => env('APOTEK_PHONE'),
    'whatsapp' => env('APOTEK_WHATSAPP'),
    'email' => env('APOTEK_EMAIL'),
    'hours' => env('APOTEK_HOURS'),
    'license_number' => env('APOTEK_LICENSE_NUMBER'),
];
