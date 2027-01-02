<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class OgImage
{
    public static function url(string $path): string
    {
        $disk  = Storage::disk('public');
        $thumb = 'og/' . md5($path) . '.jpg';

        try {
            if (!$disk->exists($thumb)) {
                $src = imagecreatefromstring($disk->get($path));
                $w = imagesx($src);
                $h = imagesy($src);
                $r = min(1, 800 / max($w, $h));

                $img = imagecreatetruecolor((int) ($w * $r), (int) ($h * $r));
                imagefill($img, 0, 0, imagecolorallocate($img, 255, 255, 255));
                imagecopyresampled($img, $src, 0, 0, 0, 0, imagesx($img), imagesy($img), $w, $h);

                // Picha za simu mara nyingi zimezungushwa kwa EXIF
                $exif  = function_exists('exif_read_data') ? @exif_read_data($disk->path($path)) : [];
                $angle = [3 => 180, 6 => -90, 8 => 90][$exif['Orientation'] ?? 0] ?? 0;
                if ($angle) {
                    $img = imagerotate($img, $angle, 0);
                }

                ob_start();
                imagejpeg($img, null, 75);
                $disk->put($thumb, ob_get_clean());
            }

            return url($disk->url($thumb));
        } catch (\Throwable $e) {
            report($e);

            return url($disk->url($path));
        }
    }
}