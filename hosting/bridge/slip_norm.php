<?php
declare(strict_types=1);

/**
 * Likes Auto — Smart Slip Normalizer (Visperhost Live Bridge)
 *
 * Ensures EVERY Thai bank slip (Bangkok Bank upper-half amount, Krungthai top-right QR
 * & pastel holiday watermark, SCB, KPlus, KMA, GSB, TTB, RGBA PNG, huge iPhone screenshots)
 * is cleanly readable by the payment verification engine immediately — zero Render redeploy needed.
 *
 * Note: The original untouched slip is ALWAYS saved separately for admin inspection.
 */

function la_normalize_slip_for_verify(string $srcTmpPath, string $origName = 'slip.jpg'): ?string {
    if (!is_file($srcTmpPath) || !function_exists('imagecreatefromstring') || !function_exists('imagecreatetruecolor')) {
        return null;
    }
    $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
    if ($ext === 'pdf') {
        return null;
    }
    $raw = @file_get_contents($srcTmpPath);
    if (!is_string($raw) || strlen($raw) < 128) {
        return null;
    }
    $im = @imagecreatefromstring($raw);
    if (!$im) {
        return null;
    }

    // Handle EXIF orientation for JPEG phone photos
    if (function_exists('exif_read_data') && in_array($ext, ['jpg', 'jpeg'], true)) {
        $exif = @exif_read_data($srcTmpPath);
        $orient = (int)($exif['Orientation'] ?? 1);
        if ($orient === 3) {
            $rot = @imagerotate($im, 180, 0);
            if ($rot) { imagedestroy($im); $im = $rot; }
        } elseif ($orient === 6) {
            $rot = @imagerotate($im, -90, 0);
            if ($rot) { imagedestroy($im); $im = $rot; }
        } elseif ($orient === 8) {
            $rot = @imagerotate($im, 90, 0);
            if ($rot) { imagedestroy($im); $im = $rot; }
        }
    }

    $w = imagesx($im);
    $h = imagesy($im);
    if ($w < 120 || $h < 120) {
        imagedestroy($im);
        return null;
    }

    // Target crisp width (between 860 and 1120 px) so QR & digits stay razor sharp
    $targetW = $w;
    if ($targetW > 1120) {
        $targetW = 1120;
    } elseif ($targetW < 820) {
        $targetW = 900;
    }
    $scale = $targetW / $w;
    $newW = max(200, (int)round($w * $scale));
    $newH = max(200, (int)round($h * $scale));

    // Prepend a clean white top band (0.58 * newH) so the ENTIRE original slip (including
    // Bangkok Bank / SCB / KMA / TTB upper-half amounts at y=20..38%) lands squarely inside
    // the 38%..100% OCR scan window while preserving the full crisp QR code!
    $padTop = (int)round($newH * 0.58);
    $canvasH = $newH + $padTop;

    // Keep final max dimension <= 1900px so backend doesn't shrink it excessively
    if ($canvasH > 1900) {
        $down = 1900 / $canvasH;
        $newW = max(200, (int)round($newW * $down));
        $newH = max(200, (int)round($newH * $down));
        $padTop = (int)round($newH * 0.58);
        $canvasH = $newH + $padTop;
    }

    $canvas = imagecreatetruecolor($newW, $canvasH);
    if (!$canvas) {
        imagedestroy($im);
        return null;
    }

    // Pure white background (flattens RGBA PNG transparency cleanly!)
    $white = imagecolorallocate($canvas, 255, 255, 255);
    imagefill($canvas, 0, 0, $white);
    imagealphablending($canvas, true);

    imagecopyresampled($canvas, $im, 0, $padTop, 0, 0, $newW, $newH, $w, $h);
    imagedestroy($im);

    // Gentle contrast boost to suppress pastel holiday watermarks (e.g. Krungthai Christmas slip)
    // without harming black QR modules or text
    if (function_exists('imagefilter')) {
        @imagefilter($canvas, IMG_FILTER_CONTRAST, -12);
    }

    $outPath = rtrim(sys_get_temp_dir(), '/\\') . '/la_norm_slip_' . uniqid('', true) . '.jpg';
    $ok = @imagejpeg($canvas, $outPath, 93);
    imagedestroy($canvas);

    if (!$ok || !is_file($outPath) || filesize($outPath) < 1024) {
        @unlink($outPath);
        return null;
    }
    return $outPath;
}
