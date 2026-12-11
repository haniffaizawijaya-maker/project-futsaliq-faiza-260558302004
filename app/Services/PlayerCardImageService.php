<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use SplQueue;

class PlayerCardImageService
{
    /**
     * Remove outer white/light background from an uploaded player card/photo,
     * crop tightly to the subject/card, and store as a transparent PNG.
     */
    public function processAndStore(UploadedFile $file): string
    {
        $raw = @file_get_contents($file->getRealPath());
        $src = $raw !== false ? @imagecreatefromstring($raw) : false;

        if (! $src || ! function_exists('imagecreatetruecolor')) {
            return $file->store('players', 'public');
        }

        $w = imagesx($src);
        $h = imagesy($src);

        // Downscale oversized camera photos (> 1000px) so BFS flood-fill stays fast & memory-safe
        $maxDim = 900;
        if ($w > $maxDim || $h > $maxDim) {
            $scale = min($maxDim / $w, $maxDim / $h);
            $nw = max(1, (int) round($w * $scale));
            $nh = max(1, (int) round($h * $scale));
            $resized = imagecreatetruecolor($nw, $nh);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
            imagedestroy($src);
            $src = $resized;
            $w = $nw;
            $h = $nh;
        }

        $dst = imagecreatetruecolor($w, $h);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
        imagefill($dst, 0, 0, $transparent);

        for ($y = 0; $y < $h; $y++) {
            for ($x = 0; $x < $w; $x++) {
                $rgb = imagecolorat($src, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;
                $alpha = ($rgb >> 24) & 0x7F;
                $col = imagecolorallocatealpha($dst, $r, $g, $b, $alpha);
                imagesetpixel($dst, $x, $y, $col);
            }
        }

        $isOuterBg = static function (int $rgb): bool {
            $alpha = ($rgb >> 24) & 0x7F;
            if ($alpha >= 110) {
                return true;
            }

            $r = ($rgb >> 16) & 0xFF;
            $g = ($rgb >> 8) & 0xFF;
            $b = $rgb & 0xFF;

            return $r >= 215 && $g >= 215 && $b >= 215;
        };

        $visited = array_fill(0, $w * $h, false);
        $queue = new SplQueue;

        for ($x = 0; $x < $w; $x++) {
            foreach ([0, $h - 1] as $y) {
                $idx = $y * $w + $x;
                if (! $visited[$idx] && $isOuterBg(imagecolorat($src, $x, $y))) {
                    $visited[$idx] = true;
                    $queue->enqueue([$x, $y]);
                }
            }
        }

        for ($y = 0; $y < $h; $y++) {
            foreach ([0, $w - 1] as $x) {
                $idx = $y * $w + $x;
                if (! $visited[$idx] && $isOuterBg(imagecolorat($src, $x, $y))) {
                    $visited[$idx] = true;
                    $queue->enqueue([$x, $y]);
                }
            }
        }

        while (! $queue->isEmpty()) {
            [$cx, $cy] = $queue->dequeue();
            imagesetpixel($dst, $cx, $cy, $transparent);

            foreach ([[1, 0], [-1, 0], [0, 1], [0, -1]] as [$dx, $dy]) {
                $nx = $cx + $dx;
                $ny = $cy + $dy;
                if ($nx >= 0 && $nx < $w && $ny >= 0 && $ny < $h) {
                    $nIdx = $ny * $w + $nx;
                    if (! $visited[$nIdx] && $isOuterBg(imagecolorat($src, $nx, $ny))) {
                        $visited[$nIdx] = true;
                        $queue->enqueue([$nx, $ny]);
                    }
                }
            }
        }

        $minX = $w;
        $minY = $h;
        $maxX = 0;
        $maxY = 0;

        for ($y = 0; $y < $h; $y++) {
            for ($x = 0; $x < $w; $x++) {
                if (! $visited[$y * $w + $x]) {
                    $minX = min($minX, $x);
                    $maxX = max($maxX, $x);
                    $minY = min($minY, $y);
                    $maxY = max($maxY, $y);
                }
            }
        }

        if ($maxX < $minX || $maxY < $minY) {
            $minX = 0;
            $minY = 0;
            $maxX = $w - 1;
            $maxY = $h - 1;
        }

        $cw = max(1, $maxX - $minX + 1);
        $ch = max(1, $maxY - $minY + 1);
        $cropped = imagecreatetruecolor($cw, $ch);
        imagealphablending($cropped, false);
        imagesavealpha($cropped, true);
        imagefill($cropped, 0, 0, imagecolorallocatealpha($cropped, 0, 0, 0, 127));
        imagecopy($cropped, $dst, 0, 0, $minX, $minY, $cw, $ch);

        ob_start();
        imagepng($cropped, null, 6);
        $pngBytes = ob_get_clean();

        imagedestroy($src);
        imagedestroy($dst);
        imagedestroy($cropped);

        $relativePath = 'players/'.Str::uuid()->toString().'.png';
        Storage::disk('public')->put($relativePath, (string) $pngBytes);

        return $relativePath;
    }
}
