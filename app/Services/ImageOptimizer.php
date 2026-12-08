<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageOptimizer
{
    /**
     * Kompres dan simpan gambar upload sebagai file WebP pada disk 'public'.
     * File SVG disimpan apa adanya tanpa konversi raster.
     */
    public static function storeAsWebp(
        UploadedFile $file,
        string $directory,
        int $maxWidth = 1600,
        int $quality = 80
    ): string {
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: '');
        if ($ext === 'svg') {
            return $file->store($directory, 'public');
        }

        if (!function_exists('imagecreatefromstring') || !function_exists('imagewebp')) {
            return $file->store($directory, 'public');
        }

        $raw = @file_get_contents($file->getRealPath());
        if ($raw === false) {
            return $file->store($directory, 'public');
        }

        $image = @imagecreatefromstring($raw);
        if (!$image) {
            return $file->store($directory, 'public');
        }

        try {
            // Perbaiki orientasi EXIF untuk foto JPEG dari kamera HP
            if (in_array($ext, ['jpg', 'jpeg'], true) && function_exists('exif_read_data')) {
                $exif = @exif_read_data($file->getRealPath());
                $orientation = $exif['Orientation'] ?? null;
                if ($orientation === 3) {
                    $image = imagerotate($image, 180, 0);
                } elseif ($orientation === 6) {
                    $image = imagerotate($image, -90, 0);
                } elseif ($orientation === 8) {
                    $image = imagerotate($image, 90, 0);
                }
            }

            if (function_exists('imagepalettetotruecolor') && !imageistruecolor($image)) {
                imagepalettetotruecolor($image);
            }

            imagealphablending($image, true);
            imagesavealpha($image, true);

            $width = imagesx($image);
            $height = imagesy($image);

            if ($maxWidth > 0 && $width > $maxWidth) {
                $newWidth = $maxWidth;
                $newHeight = (int) round(($height / $width) * $newWidth);
                $resized = imagecreatetruecolor($newWidth, $newHeight);
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
                $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
                imagefill($resized, 0, 0, $transparent);
                imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
                imagedestroy($image);
                $image = $resized;
            }

            ob_start();
            $ok = imagewebp($image, null, $quality);
            $webpData = ob_get_clean();
            imagedestroy($image);

            if (!$ok || empty($webpData)) {
                return $file->store($directory, 'public');
            }

            $filename = trim($directory, '/') . '/' . Str::random(40) . '.webp';
            Storage::disk('public')->put($filename, $webpData);

            return $filename;
        } catch (\Throwable $e) {
            if (is_resource($image) || $image instanceof \GdImage) {
                @imagedestroy($image);
            }
            return $file->store($directory, 'public');
        }
    }
}
