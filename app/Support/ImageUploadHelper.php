<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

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

    public static function hasCloudinaryConfig(): bool
    {
        $cloudName = trim((string) env('CLOUDINARY_CLOUD_NAME', ''));
        $uploadPreset = trim((string) env('CLOUDINARY_UPLOAD_PRESET', ''));
        $apiKey = trim((string) env('CLOUDINARY_API_KEY', ''));
        $apiSecret = trim((string) env('CLOUDINARY_API_SECRET', ''));

        return $cloudName !== '' && ($uploadPreset !== '' || ($apiKey !== '' && $apiSecret !== ''));
    }

    public static function store(UploadedFile $file, string $subDir): string
    {
        if (self::hasCloudinaryConfig()) {
            $cloudUrl = self::uploadToCloudinary($file, $subDir);
            if ($cloudUrl !== null) {
                return $cloudUrl;
            }
        }

        if (! self::isReadOnlyEnvironment()) {
            try {
                $dir = public_path('images/uploads/' . trim($subDir, '/'));
                File::ensureDirectoryExists($dir);
                $ext = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'jpg');
                $filename = Str::uuid()->toString() . '.' . $ext;
                $file->move($dir, $filename);

                return 'images/uploads/' . trim($subDir, '/') . '/' . $filename;
            } catch (\Throwable) {
                // Lanjut ke fallback data URI terkendali
            }
        }

        return self::toDataUri($file, 350_000);
    }

    /**
     * Simpan gambar dengan pengecekan kapasitas kolom database agar tidak pernah gagal SQLSTATE 1406.
     */
    public static function storeForColumn(
        UploadedFile $file,
        string $subDir,
        string $table,
        string $column = 'featured_image'
    ): string {
        if (self::hasCloudinaryConfig()) {
            $cloudUrl = self::uploadToCloudinary($file, $subDir);
            if ($cloudUrl !== null) {
                return $cloudUrl;
            }
        }

        if (! self::isReadOnlyEnvironment()) {
            return self::store($file, $subDir);
        }

        $maxChars = self::maxColumnLength($table, $column);

        // Kolom VARCHAR pendek (mis. VARCHAR(255) / VARCHAR(500)) tidak cukup untuk base64 data URI
        if ($maxChars !== null && $maxChars <= 2048) {
            throw ValidationException::withMessages([
                'featured_image' => sprintf(
                    'Kolom `%s.%s` bertipe VARCHAR(%d) sehingga tidak dapat menyimpan gambar base64 di Vercel. '
                    . 'Konfigurasikan CLOUDINARY_CLOUD_NAME & CLOUDINARY_UPLOAD_PRESET di Vercel, atau ubah tipe kolom `%s` menjadi LONGTEXT di TiDB Cloud.',
                    $table,
                    $column,
                    $maxChars,
                    $column
                ),
            ]);
        }

        // Untuk TEXT (65KB) batasi <= 58KB; untuk MEDIUMTEXT/LONGTEXT batasi <= 350KB
        $targetMaxChars = ($maxChars !== null && $maxChars <= 65_535)
            ? 58_000
            : 350_000;

        $dataUri = self::toDataUri($file, $targetMaxChars);

        if ($maxChars !== null && strlen($dataUri) > $maxChars) {
            throw ValidationException::withMessages([
                'featured_image' => 'Ukuran gambar terlalu besar setelah kompresi untuk kapasitas kolom database. Gunakan gambar lebih kecil (< 300 KB) atau aktifkan Cloudinary.',
            ]);
        }

        return $dataUri;
    }

    public static function maxColumnLength(string $table, string $column): ?int
    {
        try {
            $driver = DB::connection()->getDriverName();
            if (! in_array($driver, ['mysql', 'mariadb'], true)) {
                return null;
            }

            $row = DB::selectOne(
                'SELECT DATA_TYPE, CHARACTER_MAXIMUM_LENGTH FROM information_schema.columns WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ? LIMIT 1',
                [$table, $column]
            );

            if (! $row) {
                return null;
            }

            $type = strtolower((string) ($row->DATA_TYPE ?? ''));
            if (in_array($type, ['longtext', 'mediumtext'], true)) {
                return 16_000_000;
            }
            if ($type === 'text') {
                return 65_535;
            }

            $len = (int) ($row->CHARACTER_MAXIMUM_LENGTH ?? 0);

            return $len > 0 ? $len : null;
        } catch (\Throwable) {
            return null;
        }
    }

    public static function uploadToCloudinary(UploadedFile $file, string $subDir): ?string
    {
        $cloudName = trim((string) env('CLOUDINARY_CLOUD_NAME', ''));
        $uploadPreset = trim((string) env('CLOUDINARY_UPLOAD_PRESET', ''));
        $apiKey = trim((string) env('CLOUDINARY_API_KEY', ''));
        $apiSecret = trim((string) env('CLOUDINARY_API_SECRET', ''));

        if ($cloudName === '') {
            return null;
        }

        $endpoint = sprintf('https://api.cloudinary.com/v1_1/%s/image/upload', $cloudName);
        $folder = 'rental-forklift-malang/' . trim($subDir, '/');
        $realPath = $file->getRealPath();
        $contents = $realPath && is_readable($realPath) ? file_get_contents($realPath) : false;

        if ($contents === false || $contents === '') {
            return null;
        }

        try {
            $params = ['folder' => $folder];

            if ($uploadPreset !== '') {
                $params['upload_preset'] = $uploadPreset;
            } elseif ($apiKey !== '' && $apiSecret !== '') {
                $timestamp = time();
                $params['timestamp'] = $timestamp;
                $params['api_key'] = $apiKey;
                $params['signature'] = sha1("folder={$folder}&timestamp={$timestamp}{$apiSecret}");
            } else {
                return null;
            }

            $response = Http::timeout(15)
                ->attach('file', $contents, $file->getClientOriginalName() ?: 'upload.jpg')
                ->post($endpoint, $params);

            if ($response->successful()) {
                $secureUrl = (string) $response->json('secure_url', '');
                if ($secureUrl !== '') {
                    return $secureUrl;
                }
            }
        } catch (\Throwable) {
            return null;
        }

        return null;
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

    public static function toDataUri(UploadedFile $file, int $maxChars = 350_000): string
    {
        $realPath = $file->getRealPath();
        $binary = $realPath && is_readable($realPath) ? file_get_contents($realPath) : '';
        $mime = $file->getMimeType() ?: 'image/jpeg';
        $maxBinaryBytes = (int) floor(($maxChars - 32) * 3 / 4);

        if (
            $binary !== ''
            && strlen($binary) <= min(180_000, $maxBinaryBytes)
            && in_array($mime, ['image/jpeg', 'image/webp'], true)
        ) {
            return 'data:' . $mime . ';base64,' . base64_encode($binary);
        }

        if ($binary !== '' && class_exists(\Imagick::class)) {
            foreach ([[1000, 78], [800, 68], [640, 58]] as [$targetWidth, $quality]) {
                try {
                    $im = new \Imagick();
                    $im->readImageBlob($binary);
                    if ($im->getImageWidth() > $targetWidth) {
                        $im->scaleImage($targetWidth, 0);
                    }
                    $im->stripImage();
                    $im->setImageFormat('jpeg');
                    $im->setImageCompressionQuality($quality);
                    $encoded = $im->getImageBlob();
                    $im->clear();
                    $im->destroy();

                    if (is_string($encoded) && $encoded !== '' && strlen($encoded) <= $maxBinaryBytes) {
                        return 'data:image/jpeg;base64,' . base64_encode($encoded);
                    }
                } catch (\Throwable) {
                    break;
                }
            }
        }

        if ($binary !== '' && function_exists('imagecreatefromstring')) {
            foreach ([[1000, 78], [800, 68], [640, 55]] as [$targetWidth, $quality]) {
                $img = @imagecreatefromstring($binary);
                if ($img === false) {
                    break;
                }

                $width = imagesx($img);
                $height = imagesy($img);

                if ($width > $targetWidth && $height > 0) {
                    $newHeight = (int) round(($height / $width) * $targetWidth);
                    $resized = imagecreatetruecolor($targetWidth, $newHeight);
                    imagecopyresampled($resized, $img, 0, 0, 0, 0, $targetWidth, $newHeight, $width, $height);
                    imagedestroy($img);
                    $img = $resized;
                }

                ob_start();
                imagejpeg($img, null, $quality);
                $encoded = ob_get_clean();
                imagedestroy($img);

                if (is_string($encoded) && $encoded !== '') {
                    $binary = $encoded;
                    $mime = 'image/jpeg';
                    if (strlen($binary) <= $maxBinaryBytes) {
                        return 'data:image/jpeg;base64,' . base64_encode($binary);
                    }
                }
            }
        }

        return 'data:' . $mime . ';base64,' . base64_encode($binary);
    }
}
