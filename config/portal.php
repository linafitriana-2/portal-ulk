<?php

return [
    'admin' => [
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    'uploads' => [
        'disk' => env('PORTAL_UPLOAD_DISK', 'public'),
        'directory' => env('PORTAL_UPLOAD_DIRECTORY', 'portal'),
    ],
];
