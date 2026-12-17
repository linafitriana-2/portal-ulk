<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Media
{
    public static function url(?string $path): ?string
    {
        if ($path === null) {
            return null;
        }

        $normalizedPath = trim($path);

        if ($normalizedPath === '') {
            return null;
        }

        if (Str::startsWith($normalizedPath, ['http://', 'https://', '/'])) {
            return $normalizedPath;
        }

        if (Str::startsWith($normalizedPath, 'images/')) {
            // Aset contoh bawaan aplikasi (bukan hasil unggahan) tetap dilayani dari public/.
            return asset($normalizedPath);
        }

        return Storage::url($normalizedPath);
    }
}
