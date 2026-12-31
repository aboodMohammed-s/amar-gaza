<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Photo
{
    public static function store(UploadedFile $file, string $dir, string $disk): string
    {
        ini_set('memory_limit', '256M');
        $img = imagecreatefromstring($file->get());
        abort_if($img === false, 422);

        $o = $file->getMimeType() === 'image/jpeg' && function_exists('exif_read_data')
            ? (@exif_read_data($file->getRealPath())['Orientation'] ?? 1) : 1;
        if ($angle = [3 => 180, 6 => -90, 8 => 90][$o] ?? 0) {
            $img = imagerotate($img, $angle, 0);
        }

        $canvas = imagecreatetruecolor(imagesx($img), imagesy($img));
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
        imagecopy($canvas, $img, 0, 0, 0, 0, imagesx($img), imagesy($img));

        ob_start();
        imagejpeg($canvas, null, 85);
        $path = $dir.'/'.Str::random(40).'.jpg';
        Storage::disk($disk)->put($path, ob_get_clean());

        return $path;
    }
}
