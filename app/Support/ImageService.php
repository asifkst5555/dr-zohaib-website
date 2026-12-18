<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Stores uploaded images as resized WebP files for fast loading (Core Web Vitals).
 * Falls back to storing the original file if GD cannot process it.
 */
class ImageService
{
    public static function store(UploadedFile $file, string $folder, int $maxWidth = 1600, int $quality = 80): string
    {
        $name = $folder.'/'.now()->format('Ym').'/'.Str::random(24);
        $src = @imagecreatefromstring((string) file_get_contents($file->getRealPath()));

        if (! $src || ! function_exists('imagewebp')) {
            return $file->storeAs(dirname($name), basename($name).'.'.$file->extension(), 'public');
        }

        $w = imagesx($src);
        $h = imagesy($src);
        if ($w > $maxWidth) {
            $newH = (int) round($h * $maxWidth / $w);
            $dst = imagecreatetruecolor($maxWidth, $newH);
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $maxWidth, $newH, $w, $h);
            imagedestroy($src);
            $src = $dst;
        }

        ob_start();
        imagewebp($src, null, $quality);
        $bytes = ob_get_clean();
        imagedestroy($src);

        Storage::disk('public')->put($name.'.webp', $bytes);

        return $name.'.webp';
    }

    public static function delete(?string $path): void
    {
        if ($path && ! Str::startsWith($path, ['/', 'http'])) {
            Storage::disk('public')->delete($path);
        }
    }
}
