<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class ProductImage
{
    public static function resolve(?string $imagePath): string
    {
        if (!$imagePath) {
            return asset('images/no-image.png');
        }

        $normalized = ltrim(str_replace('\\', '/', trim($imagePath)), '/');

        if (str_starts_with($normalized, 'storage/')) {
            $normalized = substr($normalized, strlen('storage/'));
        } elseif (str_starts_with($normalized, 'public/')) {
            $normalized = substr($normalized, strlen('public/'));
        }

        if (str_starts_with($normalized, 'images/')) {
            $normalized = substr($normalized, strlen('images/'));
        }

        $extensions = ['', '.jpg', '.jpeg', '.png', '.webp', '.jfif', '.bmp'];

        foreach ($extensions as $extension) {
            $candidate = $normalized . $extension;

            if (is_file(public_path('images/' . $candidate))) {
                return asset('images/' . $candidate);
            }

            if (Storage::disk('public')->exists($candidate)) {
                return asset('storage/' . $candidate);
            }
        }

        return asset('images/no-image.png');
    }
}
