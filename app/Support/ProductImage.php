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

        $extensions = ['', '.jpg', '.jpeg', '.png', '.webp', '.jfif', '.bmp'];

        foreach ($extensions as $extension) {
            $path = $imagePath . $extension;

            if (Storage::disk('public')->exists($path)) {
                return asset('storage/' . $path);
            }
        }

        return asset('images/no-image.png');
    }
}
