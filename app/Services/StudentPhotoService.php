<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StudentPhotoService
{
    /**
     * Process an uploaded student photo:
     * - Automatic Pasfoto 3:4 crop/aspect ratio
     * - Formal Studio Blue background (#0050d8 / #0b5ed7)
     * - Official BKS TPQ logo on top-left
     * - Official TPQ Mushalla Al-Muttaqin logo on top-right
     * - Official bottom ribbon: TPQ MUSHALLA AL-MUTTAQIN
     *
     * @param UploadedFile|string $file Uploaded file or path to file
     * @return string Stored relative path under public disk (e.g. 'students/xyz.jpg')
     */
    public static function processAndStore($file): string
    {
        $filename = Str::random(40) . '.jpg';
        $relativeStoragePath = 'students/' . $filename;
        $absoluteStorageDir = storage_path('app/public/students');

        if (!is_dir($absoluteStorageDir)) {
            mkdir($absoluteStorageDir, 0755, true);
        }

        $absoluteOutputPath = $absoluteStorageDir . DIRECTORY_SEPARATOR . $filename;

        // Temporary input file path
        $tempInputPath = $file instanceof UploadedFile ? $file->getRealPath() : $file;

        // Asset logos
        $bksLogo = public_path('assets/images/logobkstpq.png');
        if (!file_exists($bksLogo)) {
            $bksLogo = public_path('assets/images/logobkstpq.jpg');
        }

        $almuttaqinLogo = public_path('assets/images/logo_almuttaqin.png');

        // Try Python AI processor first
        $pythonScript = base_path('scripts/process_pasfoto.py');
        $success = false;

        if (file_exists($pythonScript)) {
            $pythonCmd = 'python ' . escapeshellarg($pythonScript) . ' ' .
                escapeshellarg($tempInputPath) . ' ' .
                escapeshellarg($absoluteOutputPath) . ' ' .
                escapeshellarg($bksLogo) . ' ' .
                escapeshellarg($almuttaqinLogo);

            $output = [];
            $returnCode = 0;
            @exec($pythonCmd . ' 2>&1', $output, $returnCode);

            if ($returnCode === 0 && file_exists($absoluteOutputPath) && filesize($absoluteOutputPath) > 1000) {
                $success = true;
            } else {
                Log::warning('Python pasfoto processing failed, using GD fallback: ' . implode(' | ', $output));
            }
        }

        // Fallback to PHP GD if Python was not available or failed
        if (!$success) {
            self::processWithGd($tempInputPath, $absoluteOutputPath, $bksLogo, $almuttaqinLogo);
        }

        return $relativeStoragePath;
    }

    /**
     * High quality pure PHP GD processor fallback.
     */
    public static function processWithGd(string $inputPath, string $outputPath, string $bksLogoPath, string $almuttaqinLogoPath): void
    {
        $imageInfo = @getimagesize($inputPath);
        if (!$imageInfo) {
            // Copy file directly if not an image
            copy($inputPath, $outputPath);
            return;
        }

        $mime = $imageInfo['mime'];
        $src = match ($mime) {
            'image/jpeg', 'image/jpg' => @imagecreatefromjpeg($inputPath),
            'image/png' => @imagecreatefrompng($inputPath),
            'image/webp' => @imagecreatefromwebp($inputPath),
            default => null,
        };

        if (!$src) {
            copy($inputPath, $outputPath);
            return;
        }

        $srcW = imagesx($src);
        $srcH = imagesy($src);

        $targetW = 600;
        $targetH = 800;

        // Crop to 3:4 aspect ratio
        $targetRatio = 3 / 4;
        $srcRatio = $srcW / $srcH;

        if ($srcRatio > $targetRatio) {
            $cropW = (int) ($srcH * $targetRatio);
            $cropH = $srcH;
            $cropX = (int) (($srcW - $cropW) / 2);
            $cropY = 0;
        } else {
            $cropW = $srcW;
            $cropH = (int) ($srcW / $targetRatio);
            $cropX = 0;
            $cropY = 0; // Prioritize head at top
        }

        $final = imagecreatetruecolor($targetW, $targetH);

        // Fill background with formal studio blue (#0b5ed7)
        $blueBg = imagecolorallocate($final, 11, 94, 215);
        imagefill($final, 0, 0, $blueBg);

        // Copy and resize person
        imagecopyresampled($final, $src, 0, 0, $cropX, $cropY, $targetW, $targetH, $cropW, $cropH);

        // Watermark Logos
        // 1. BKS TPQ Logo on Top-Left
        self::overlayLogoGd($final, $bksLogoPath, 20, 20, 80);

        // 2. Al-Muttaqin Logo on Top-Right
        self::overlayLogoGd($final, $almuttaqinLogoPath, $targetW - 100, 20, 80);

        // 3. Bottom Banner: "TPQ MUSHALLA AL-MUTTAQIN"
        $ribbonH = 32;
        $ribbonY = $targetH - $ribbonH;
        $ribbonBg = imagecolorallocate($final, 6, 78, 59); // Emerald Green
        $goldLine = imagecolorallocate($final, 245, 158, 11); // Gold Accent

        imagefilledrectangle($final, 0, $ribbonY, $targetW, $targetH, $ribbonBg);
        imageline($final, 0, $ribbonY, $targetW, $ribbonY, $goldLine);
        imageline($final, 0, $ribbonY + 1, $targetW, $ribbonY + 1, $goldLine);

        $textColor = imagecolorallocate($final, 255, 255, 255);
        $fontPath = 'C:\\Windows\\Fonts\\arial.ttf';
        $text = 'TPQ MUSHALLA AL-MUTTAQIN';

        if (file_exists($fontPath)) {
            $bbox = imagettfbbox(11, 0, $fontPath, $text);
            $textW = abs($bbox[4] - $bbox[0]);
            $textX = (int) (($targetW - $textW) / 2);
            $textY = $ribbonY + 21;
            imagettftext($final, 11, 0, $textX, $textY, $textColor, $fontPath, $text);
        } else {
            $font = 3;
            $textW = imagefontwidth($font) * strlen($text);
            $textX = (int) (($targetW - $textW) / 2);
            $textY = $ribbonY + 8;
            imagestring($final, $font, $textX, $textY, $text, $textColor);
        }

        imagejpeg($final, $outputPath, 95);

        imagedestroy($src);
        imagedestroy($final);
    }

    private static function overlayLogoGd($targetImg, string $logoPath, int $posX, int $posY, int $targetHeight): void
    {
        if (!file_exists($logoPath)) {
            return;
        }

        $info = @getimagesize($logoPath);
        if (!$info) {
            return;
        }

        $logo = match ($info['mime']) {
            'image/png' => @imagecreatefrompng($logoPath),
            'image/jpeg', 'image/jpg' => @imagecreatefromjpeg($logoPath),
            default => null,
        };

        if (!$logo) {
            return;
        }

        $origW = imagesx($logo);
        $origH = imagesy($logo);

        $targetW = (int) ($origW * ($targetHeight / $origH));

        imagecopyresampled($targetImg, $logo, $posX, $posY, 0, 0, $targetW, $targetHeight, $origW, $origH);
        imagedestroy($logo);
    }
}
