<?php

namespace App\Support;

class Media
{
    /**
     * Resolve a stored media path to a public URL that works with or without a storage symlink.
     */
    public static function url(?string $path): string
    {
        if (empty($path)) {
            return '';
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $clean = ltrim($path, '/');

        // Map seeded storage paths directly to static files in public/images/store/
        $candidates = [
            'images/store/'.$clean,
            'images/store/products/'.basename($clean),
            'images/store/'.basename($clean),
        ];

        foreach ($candidates as $rel) {
            if (is_file(public_path($rel))) {
                return asset($rel);
            }
        }

        return asset('storage/'.$clean);
    }
}
