<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ImageUploadHelper
{
    public static function isReadOnlyEnvironment(): bool
    {
        if ((bool) getenv('VERCEL') || (bool) env('VERCEL')) {
            return true;
        }

        if (app()->environment('production')) {
            return true;
        }

        $imagesDir = public_path('images');

        return ! is_dir($imagesDir) || ! is_writable($imagesDir);
    }

    public static function store(UploadedFile $file, string $subDir): string
    {
        if (self::isReadOnlyEnvironment()) {
            return self::toDataUri($file);
        }

        try {
            $dir = public_path('images/uploads/' . trim($subDir, '/'));
            File::ensureDirectoryExists($dir);
            $ext = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'jpg');
            $filename = Str::uuid()->toString() . '.' . $ext;
            $file->move($dir, $filename);

            return 'images/uploads/' . trim($subDir, '/') . '/' . $filename;
        } catch (\Throwable) {
            return self::toDataUri($file);
        }
    }

    public static function deleteOld(?string $path): void
    {
        if (! $path) {
            return;
        }

        $trimmed = trim($path);

        if (
            str_starts_with($trimmed, 'data:')
            || str_starts_with($trimmed, 'http://')
            || str_starts_with($trimmed, 'https://')
            || ! str_starts_with($trimmed, 'images/uploads/')
            || self::isReadOnlyEnvironment()
        ) {
            return;
        }

        try {
            $fullPath = public_path($trimmed);
            if (File::exists($fullPath) && is_writable($fullPath)) {
                File::delete($fullPath);
            }
        } catch (\Throwable) {
            // Abaikan error penghapusan pada filesystem read-only
        }
    }

    public static function toDataUri(UploadedFile $file): string
    {
        $realPath = $file->getRealPath();
        $binary = $realPath && is_readable($realPath) ? file_get_contents($realPath) : '';
        $mime = $file->getMimeType() ?: 'image/jpeg';

        // Jika gambar sudah dikompres di browser (JPEG/WEBP <= 180 KB), langsung encode tanpa beban CPU server
        if (
            $binary !== ''
            && strlen($binary) <= 180_000
            && in_array($mime, ['image/jpeg', 'image/webp'], true)
        ) {
            return 'data:' . $mime . ';base64,' . base64_encode($binary);
        }

        if ($binary !== '' && class_exists(\Imagick::class)) {
            try {
                $im = new \Imagick();
                $im->readImageBlob($binary);
                $width = $im->getImageWidth();
                if ($width > 1000) {
                    $im->scaleImage(1000, 0);
                }
                $im->stripImage();
                $im->setImageFormat('jpeg');
                $im->setImageCompressionQuality(78);
                $encoded = $im->getImageBlob();
                $im->clear();
                $im->destroy();
                if (is_string($encoded) && $encoded !== '') {
                    return 'data:image/jpeg;base64,' . base64_encode($encoded);
                }
            } catch (\Throwable) {
                // Lanjut ke fallback GD / raw
            }
        }

        if ($binary !== '' && function_exists('imagecreatefromstring')) {
            $img = @imagecreatefromstring($binary);
            if ($img !== false) {
                $width = imagesx($img);
                $height = imagesy($img);
                $maxWidth = 1000;

                if ($width > $maxWidth && $height > 0) {
                    $newWidth = $maxWidth;
                    $newHeight = (int) round(($height / $width) * $newWidth);
                    $resized = imagecreatetruecolor($newWidth, $newHeight);

                    if ($mime === 'image/png' || $mime === 'image/webp') {
                        imagealphablending($resized, false);
                        imagesavealpha($resized, true);
                    }

                    imagecopyresampled($resized, $img, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
                    imagedestroy($img);
                    $img = $resized;
                }

                ob_start();
                if ($mime === 'image/webp' && function_exists('imagewebp')) {
                    imagewebp($img, null, 78);
                } elseif ($mime === 'image/png' && strlen($binary) <= 180000) {
                    imagepng($img, null, 8);
                } else {
                    imagejpeg($img, null, 78);
                    $mime = 'image/jpeg';
                }
                $encoded = ob_get_clean();
                imagedestroy($img);

                if (is_string($encoded) && $encoded !== '') {
                    $binary = $encoded;
                }
            }
        }

        return 'data:' . $mime . ';base64,' . base64_encode($binary);
    }
}
