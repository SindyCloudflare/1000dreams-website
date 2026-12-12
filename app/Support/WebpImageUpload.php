<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class WebpImageUpload
{
    public static function store(
        TemporaryUploadedFile $file,
        string $directory,
        string $disk = 'public',
        int $quality = 85,
    ): string {
        $extension = strtolower($file->getClientOriginalExtension());

        if ($extension === 'webp') {
            return $file->store($directory, $disk);
        }

        $contents = file_get_contents($file->getRealPath());

        if ($contents === false) {
            return $file->store($directory, $disk);
        }

        $image = @imagecreatefromstring($contents);

        if ($image === false) {
            return $file->store($directory, $disk);
        }

        imagepalettetotruecolor($image);
        imagealphablending($image, false);
        imagesavealpha($image, true);

        ob_start();
        $encoded = imagewebp($image, null, $quality);
        $webpData = ob_get_clean();
        imagedestroy($image);

        if (! $encoded || $webpData === false) {
            return $file->store($directory, $disk);
        }

        $path = trim($directory, '/').'/'.Str::ulid().'.webp';
        Storage::disk($disk)->put($path, $webpData);

        return $path;
    }
}
