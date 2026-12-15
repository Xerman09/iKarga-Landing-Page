<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageSanitizerService
{
    /**
     * Strip EXIF/GPS metadata by re-encoding the image through GD when available,
     * and store it securely in private local storage.
     */
    public function stripExifAndStore(UploadedFile $file, string $directory = 'price-reports'): string
    {
        $mime = (string) $file->getMimeType();
        $extension = match ($mime) {
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => 'jpg',
        };

        $filename = sprintf('%s/%s.%s', trim($directory, '/'), Str::uuid()->toString(), $extension);
        $rawBytes = $file->get();

        if (function_exists('imagecreatefromstring')) {
            $resource = @imagecreatefromstring($rawBytes);
            if ($resource !== false) {
                ob_start();
                match ($extension) {
                    'png' => imagepng($resource, null, 6),
                    'webp' => function_exists('imagewebp') ? imagewebp($resource, null, 85) : imagejpeg($resource, null, 85),
                    default => imagejpeg($resource, null, 85),
                };
                $sanitizedBytes = (string) ob_get_clean();
                imagedestroy($resource);

                if ($sanitizedBytes !== '') {
                    Storage::disk('local')->put($filename, $sanitizedBytes);

                    return $filename;
                }
            }
        }

        Storage::disk('local')->put($filename, $rawBytes);

        return $filename;
    }
}
