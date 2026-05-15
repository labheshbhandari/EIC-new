<?php

namespace App\Core;

/**
 * QR code generation using qrserver.com (no library, no Composer dep).
 * Saves PNGs locally so they can be attached / embedded in emails.
 */
class QrCode
{
    /**
     * Generate QR for $data, save to storage/uploads/qr/{filename}.png,
     * and return the relative storage path (e.g. "qr/A7777.png") on success.
     */
    public static function save(string $data, string $filename, int $size = 300): ?string
    {
        $name = preg_replace('/[^A-Za-z0-9_\-]/', '_', $filename) . '.png';
        $dir  = BASE_PATH . '/storage/uploads/qr/';
        @mkdir($dir, 0755, true);
        $path = $dir . $name;

        $apiUrl = sprintf(
            'https://api.qrserver.com/v1/create-qr-code/?size=%dx%d&margin=10&data=%s',
            $size, $size, rawurlencode($data)
        );

        $ch = curl_init($apiUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);
        $bytes = curl_exec($ch);
        $code  = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($code !== 200 || !$bytes) {
            Logger::warn("QR generation failed (HTTP {$code}) for: {$data}");
            return null;
        }

        if (file_put_contents($path, $bytes) === false) {
            Logger::warn("QR write failed: {$path}");
            return null;
        }

        return 'qr/' . $name;
    }

    /**
     * Stream a QR PNG as a forced download.
     */
    public static function download(string $filename): void
    {
        $name = preg_replace('/[^A-Za-z0-9_\-]/', '_', $filename) . '.png';
        $path = BASE_PATH . '/storage/uploads/qr/' . $name;
        if (!is_file($path)) {
            http_response_code(404);
            echo 'QR not found.';
            exit;
        }
        header('Content-Type: image/png');
        header('Content-Disposition: attachment; filename="QR_' . $name . '"');
        header('Content-Length: ' . filesize($path));
        header('Cache-Control: no-cache, no-store, must-revalidate');
        readfile($path);
        exit;
    }

    /**
     * Stream a QR PNG inline (for serving via /qr/{regNo} so emails can <img> it).
     */
    public static function serve(string $filename): void
    {
        $name = preg_replace('/[^A-Za-z0-9_\-]/', '_', $filename) . '.png';
        $path = BASE_PATH . '/storage/uploads/qr/' . $name;
        if (!is_file($path)) { http_response_code(404); exit; }
        header('Content-Type: image/png');
        header('Cache-Control: public, max-age=3600');
        header('Content-Length: ' . filesize($path));
        readfile($path);
        exit;
    }

    /** Returns the absolute web URL for a QR (so it can be linked from emails). */
    public static function urlFor(string $regNo): string
    {
        return url('/qr/' . rawurlencode($regNo));
    }
}
