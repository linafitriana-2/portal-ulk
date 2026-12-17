<?php

return [
    'admin' => [
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    'uploads' => [
        'directory' => env('PORTAL_UPLOAD_DIRECTORY', 'portal'),
    ],
];
