<?php

namespace App\Support;

use App\Models\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class ImageStore
{
    public const DISK = 'public';

    public const MAX_WIDTH = 2000;

    /** About 24 megapixels. Larger images could exhaust the server's memory. */
    public const MAX_PIXELS = 24000000;

    public const FOLDERS = [
        'library',
        'brands',
        'projects',
        'clients',
        'team',
        'testimonials',
        'blog',
        'services',
        'industries',
        'events',
        'seo',
        'courses',
        'workshops',
    ];
    private const TYPES = [
        IMAGETYPE_JPEG => 'jpeg',
        IMAGETYPE_PNG => 'png',
        IMAGETYPE_WEBP => 'webp',
    ];

    /** Process the file, store it, and register it in the media table. */
    public static function upload(
        UploadedFile $file,
        string $folder = 'library',
        ?string $alt = null,
        string $collection = 'library',
        ?Model $attachTo = null
    ): Media {
        $meta = self::process($file, $folder);

        try {
            return Media::create([
                'file_name' => $meta['file_name'],
                'path' => $meta['path'],
                'disk' => self::DISK,
                'mime_type' => $meta['mime'],
                'size' => $meta['size'],
                'width' => $meta['width'],
                'height' => $meta['height'],
                'alt_text' => $alt,
                'model_type' => $attachTo ? $attachTo::class : null,
                'model_id' => $attachTo?->getKey(),
                'collection' => $collection,
                'uploaded_by' => auth()->id(),
            ]);
        } catch (\Throwable $e) {
            // Never leave an orphan file behind if the database write fails.
            Storage::disk(self::DISK)->delete($meta['path']);

            throw $e;
        }
    }

    /**
     * Validate the real image content, re-encode it (this removes anything hidden inside the file),
     * resize it if it is very wide, and write it with a random file name.
     *
     * @return array{path:string,mime:string,size:int,width:int,height:int,file_name:string}
     */
    public static function process(UploadedFile $file, string $folder = 'library'): array
    {
        if (! extension_loaded('gd')) {
            throw new RuntimeException('The PHP GD extension is not enabled, so images cannot be processed.');
        }

        $folder = in_array($folder, self::FOLDERS, true) ? $folder : 'library';

        $tmp = $file->getRealPath();
        $info = $tmp ? @getimagesize($tmp) : false;

        if (! $info || ! isset(self::TYPES[$info[2]])) {
            throw new RuntimeException('Only JPG, PNG and WebP images are allowed.');
        }

        if ($info[0] * $info[1] > self::MAX_PIXELS) {
            throw new RuntimeException('The image has too many pixels. Please use one smaller than about 24 megapixels.');
        }

        @ini_set('memory_limit', '384M');

        $type = self::TYPES[$info[2]];

        $image = match ($type) {
            'jpeg' => @imagecreatefromjpeg($tmp),
            'png' => @imagecreatefrompng($tmp),
            'webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($tmp) : false,
        };

        if (! $image) {
            throw new RuntimeException('The image could not be read. The file may be damaged.');
        }

        if (function_exists('imagepalettetotruecolor')) {
            imagepalettetotruecolor($image);
        }

        // Phone photos: turn the picture the right way up before the EXIF data is dropped.
        if ($type === 'jpeg' && function_exists('exif_read_data')) {
            $exif = @exif_read_data($tmp);
            $angle = match ((int) ($exif['Orientation'] ?? 1)) {
                3 => 180,
                6 => -90,
                8 => 90,
                default => 0,
            };

            if ($angle !== 0) {
                $rotated = imagerotate($image, $angle, 0);
                if ($rotated) {
                    $image = $rotated;
                }
            }
        }

        $w = imagesx($image);
        $h = imagesy($image);

        if ($w > self::MAX_WIDTH) {
            $newW = self::MAX_WIDTH;
            $newH = max(1, (int) round($h * $newW / $w));

            $resized = imagecreatetruecolor($newW, $newH);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagefill($resized, 0, 0, imagecolorallocatealpha($resized, 0, 0, 0, 127));
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $newW, $newH, $w, $h);

            $image = $resized;
            $w = $newW;
            $h = $newH;
        }

        imagealphablending($image, false);
        imagesavealpha($image, true);

        ob_start();
        if (function_exists('imagewebp')) {
            imagewebp($image, null, 82);
            $ext = 'webp';
            $mime = 'image/webp';
        } elseif ($type === 'png') {
            imagepng($image, null, 6);
            $ext = 'png';
            $mime = 'image/png';
        } else {
            imagejpeg($image, null, 85);
            $ext = 'jpg';
            $mime = 'image/jpeg';
        }
        $binary = (string) ob_get_clean();

        if ($binary === '') {
            throw new RuntimeException('The image could not be processed.');
        }

        $path = $folder . '/' . now()->format('Y/m') . '/' . Str::uuid() . '.' . $ext;

        if (! Storage::disk(self::DISK)->put($path, $binary)) {
            throw new RuntimeException('The image could not be saved. Please check the storage folder permissions.');
        }

        $base = Str::slug(Str::limit(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME), 80, ''));

        return [
            'path' => $path,
            'mime' => $mime,
            'size' => strlen($binary),
            'width' => $w,
            'height' => $h,
            'file_name' => ($base !== '' ? $base : 'image') . '.' . $ext,
        ];
    }
}
