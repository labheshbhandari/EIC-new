<?php

namespace App\Models;

use App\Core\Database;
use App\Core\FileUpload;

class Gallery extends Model
{
    protected static string $table = 'gallery_master';
    protected static string $primaryKey = 'gallery_id';

    public static function recent(int $limit = 0): array
    {
        $sql = "SELECT * FROM gallery_master ORDER BY gallery_id DESC";
        if ($limit) $sql .= ' LIMIT ' . $limit;
        return Database::fetchAll($sql);
    }

    public static function imagesFor(int $galleryId): array
    {
        return Database::fetchAll(
            "SELECT gal_img_id, all_images FROM gallery_images_master WHERE gallery_id = :id ORDER BY gal_img_id",
            ['id' => $galleryId]
        );
    }

    public static function findForEvent(int $eventId): ?array
    {
        return Database::fetch(
            "SELECT * FROM gallery_master WHERE event_id = :id ORDER BY gallery_id DESC LIMIT 1",
            ['id' => $eventId]
        );
    }

    public static function addImage(int $galleryId, string $path): int
    {
        return Database::insert('gallery_images_master', [
            'gallery_id' => $galleryId,
            'all_images' => $path,
        ]);
    }

    public static function deleteImage(int $imageId): bool
    {
        $row = Database::fetch("SELECT all_images FROM gallery_images_master WHERE gal_img_id = :id", ['id' => $imageId]);
        if (!$row) return false;
        Database::delete('gallery_images_master', 'gal_img_id = :id', ['id' => $imageId]);
        FileUpload::delete($row['all_images']);
        return true;
    }

    public static function deleteWithImages(int $galleryId): void
    {
        $g = self::find($galleryId);
        if (!$g) return;
        foreach (self::imagesFor($galleryId) as $img) {
            FileUpload::delete($img['all_images']);
        }
        Database::delete('gallery_images_master', 'gallery_id = :id', ['id' => $galleryId]);
        if (!empty($g['cover_img'])) FileUpload::delete($g['cover_img']);
        Database::delete('gallery_master', 'gallery_id = :id', ['id' => $galleryId]);
    }
}
