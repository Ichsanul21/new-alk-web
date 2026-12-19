<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImagePipeline
{
    private const MAX_WIDTH = 1600;

    private const VARIANTS = [640, 1280];

    /**
     * Store an upload as WebP and generate responsive variants.
     *
     * @return array{path: string, width: int|null, height: int|null}
     */
    public static function store(UploadedFile $file, string $directory): array
    {
        $contents = @file_get_contents($file->getRealPath());
        $source = $contents ? @imagecreatefromstring($contents) : false;

        if (! $source) {
            $path = $file->store($directory, 'assets');
            $size = @getimagesize($file->getRealPath());

            return [
                'path' => $path,
                'width' => $size[0] ?? null,
                'height' => $size[1] ?? null,
            ];
        }

        $width = imagesx($source);
        $height = imagesy($source);

        $base = self::resize($source, $width, $height, min(self::MAX_WIDTH, max($width, $height)));
        $baseWidth = imagesx($base);
        $baseHeight = imagesy($base);

        $basePath = trim($directory, '/').'/'.Str::uuid().'.webp';
        self::put($basePath, $base);

        foreach (self::VARIANTS as $target) {
            if (max($width, $height) <= $target) {
                continue;
            }

            $variant = self::resize($source, $width, $height, $target);
            self::put(self::variantPath($basePath, $target), $variant);
            imagedestroy($variant);
        }

        imagedestroy($base);
        imagedestroy($source);

        return [
            'path' => $basePath,
            'width' => $baseWidth,
            'height' => $baseHeight,
        ];
    }

    public static function delete(?string $path): void
    {
        if (! $path || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        if (str_starts_with($path, 'samples/')) {
            return;
        }

        $paths = [$path];

        foreach (self::VARIANTS as $target) {
            $paths[] = self::variantPath($path, $target);
        }

        Storage::disk('assets')->delete($paths);
    }

    private static function resize($source, int $width, int $height, int $max): \GdImage
    {
        $scale = min(1, $max / max($width, $height));
        $newWidth = max(1, (int) round($width * $scale));
        $newHeight = max(1, (int) round($height * $scale));

        $canvas = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
        imagefill($canvas, 0, 0, $transparent);
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        return $canvas;
    }

    private static function put(string $path, \GdImage $image): void
    {
        ob_start();
        imagewebp($image, null, 82);
        $contents = ob_get_clean();

        Storage::disk('assets')->put($path, $contents);
    }

    private static function variantPath(string $path, int $width): string
    {
        $extension = pathinfo($path, PATHINFO_EXTENSION);
        $base = substr($path, 0, -(strlen($extension) + 1));

        return $base.'-'.$width.'.'.$extension;
    }
}
