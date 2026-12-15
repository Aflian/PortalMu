<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageService
{
    public function uploadAndProcess(UploadedFile $file, string $directory = 'posts', int $maxWidth = 1200, int $quality = 80): string
    {
        if (! extension_loaded('gd')) {
            throw new \RuntimeException('Ekstensi GD tidak tersedia untuk konversi gambar.');
        }

        // Validate file is an image
        $mime = $file->getMimeType();
        if (! in_array($mime, ['image/jpeg', 'image/png', 'image/webp'])) {
            throw new \InvalidArgumentException('File must be JPEG, PNG, or WebP.');
        }

        // Read image with GD
        $image = match ($file->getMimeType()) {
            'image/jpeg' => imagecreatefromjpeg($file->getRealPath()),
            'image/png' => imagecreatefrompng($file->getRealPath()),
            'image/webp' => imagecreatefromwebp($file->getRealPath()),
            default => throw new \InvalidArgumentException('Unsupported image format.'),
        };

        if (! $image) {
            throw new \RuntimeException('Failed to read image.');
        }

        $width = imagesx($image);
        $height = imagesy($image);

        // Resize if width exceeds maxWidth
        if ($width > $maxWidth) {
            $newWidth = $maxWidth;
            $newHeight = max(1, (int) round($height * ($maxWidth / $width)));
            $resized = imagecreatetruecolor(max(1, $newWidth), max(1, $newHeight));
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            imagedestroy($image);
            $image = $resized;
            $width = $newWidth;
            $height = $newHeight;
        }

        // Generate unique filename with WebP extension
        $filename = Str::random(40).'.webp';
        $path = trim($directory, '/').'/'.$filename;

        // Save as WebP
        $tempPath = sys_get_temp_dir().'/'.$filename;
        imagewebp($image, $tempPath, 80);
        $contents = file_get_contents($tempPath);
        if ($contents !== false) {
            Storage::disk('public')->put($path, $contents);
        }
        @unlink($tempPath);
        imagedestroy($image);

        return $path;
    }

    public function delete(string $path): bool
    {
        return Storage::disk('public')->delete($path);
    }
}
