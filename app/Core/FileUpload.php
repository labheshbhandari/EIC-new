<?php

namespace App\Core;

/**
 * Secure file upload handler.
 * - Whitelists extensions
 * - Verifies MIME against extension (no script-disguised-as-image)
 * - Caps size
 * - Randomizes filename so existing files can't be overwritten
 * - Stores under public/uploads/{subdir}/{random}.{ext}
 */
class FileUpload
{
    private const IMAGE_EXT  = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif'];
    private const IMAGE_MIME = [
        'image/jpeg', 'image/jpg', 'image/png', 'image/gif',
        'image/webp', 'image/avif',
    ];
    private const DEFAULT_MAX = 10 * 1024 * 1024; // 10 MB

    /**
     * Process a single uploaded file from $_FILES.
     * Returns ['ok' => true, 'path' => 'subdir/randomname.jpg'] or
     *         ['ok' => false, 'error' => 'message']
     */
    public static function image(?array $file, string $subdir, int $maxBytes = self::DEFAULT_MAX): array
    {
        if (!$file || !is_uploaded_file($file['tmp_name'] ?? '')) {
            return ['ok' => false, 'error' => 'No file uploaded.'];
        }
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => self::uploadErrorMessage($file['error'])];
        }
        if ($file['size'] > $maxBytes) {
            return ['ok' => false, 'error' => 'File too large. Max ' . self::humanSize($maxBytes) . '.'];
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, self::IMAGE_EXT, true)) {
            return ['ok' => false, 'error' => 'Only image files (jpg, png, gif, webp, avif) are allowed.'];
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = $finfo ? finfo_file($finfo, $file['tmp_name']) : ($file['type'] ?? '');
        if ($finfo) finfo_close($finfo);

        if (!in_array($mime, self::IMAGE_MIME, true)) {
            return ['ok' => false, 'error' => 'File type does not match its extension.'];
        }

        // Defense in depth: verify it is actually a parseable image
        $info = @getimagesize($file['tmp_name']);
        if ($info === false) {
            return ['ok' => false, 'error' => 'Uploaded file is not a valid image.'];
        }

        $relSubdir = trim($subdir, '/');
        $absDir    = BASE_PATH . '/public/uploads/' . $relSubdir;
        if (!is_dir($absDir)) {
            @mkdir($absDir, 0755, true);
        }

        $name = bin2hex(random_bytes(12)) . '.' . $ext;
        $dest = $absDir . '/' . $name;

        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            return ['ok' => false, 'error' => 'Failed to save uploaded file.'];
        }

        return ['ok' => true, 'path' => $relSubdir . '/' . $name];
    }

    /** Process multiple uploads from a single field name="images[]". Returns list of relative paths. */
    public static function images(?array $filesField, string $subdir, int $maxBytes = self::DEFAULT_MAX): array
    {
        $paths = [];
        $errors = [];
        if (!$filesField || !isset($filesField['name']) || !is_array($filesField['name'])) {
            return ['paths' => [], 'errors' => []];
        }
        $count = count($filesField['name']);
        for ($i = 0; $i < $count; $i++) {
            if (($filesField['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) continue;
            $one = [
                'name'     => $filesField['name'][$i],
                'type'     => $filesField['type'][$i],
                'tmp_name' => $filesField['tmp_name'][$i],
                'error'    => $filesField['error'][$i],
                'size'     => $filesField['size'][$i],
            ];
            $result = self::image($one, $subdir, $maxBytes);
            if ($result['ok']) {
                $paths[] = $result['path'];
            } else {
                $errors[] = $one['name'] . ': ' . $result['error'];
            }
        }
        return ['paths' => $paths, 'errors' => $errors];
    }

    /** Delete a previously-uploaded file (relative path from public/uploads). */
    public static function delete(string $relPath): bool
    {
        $relPath = ltrim($relPath, '/');
        if ($relPath === '' || str_contains($relPath, '..')) return false;
        $abs = BASE_PATH . '/public/uploads/' . $relPath;
        return is_file($abs) ? @unlink($abs) : false;
    }

    /** Web URL for an admin-uploaded file. */
    public static function urlFor(string $relPath): string
    {
        return url('/uploads/' . ltrim($relPath, '/'));
    }

    private static function uploadErrorMessage(int $code): string
    {
        return match ($code) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'File is too large.',
            UPLOAD_ERR_PARTIAL                        => 'Upload was interrupted. Try again.',
            UPLOAD_ERR_NO_FILE                        => 'No file selected.',
            UPLOAD_ERR_NO_TMP_DIR                     => 'Server temp directory missing.',
            UPLOAD_ERR_CANT_WRITE                     => 'Server could not write the file.',
            default                                   => 'Upload failed.',
        };
    }

    private static function humanSize(int $bytes): string
    {
        if ($bytes >= 1048576) return round($bytes / 1048576, 1) . ' MB';
        if ($bytes >= 1024)    return round($bytes / 1024, 1) . ' KB';
        return $bytes . ' B';
    }
}
