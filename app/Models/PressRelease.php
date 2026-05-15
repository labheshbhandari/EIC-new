<?php

namespace App\Models;

use App\Core\Database;
use App\Core\FileUpload;

class PressRelease extends Model
{
    protected static string $table = 'press_release_master';
    protected static string $primaryKey = 'pr_id';

    public static function recent(int $limit = 0): array
    {
        $sql = "SELECT * FROM press_release_master WHERE COALESCE(status,1) = 1 ORDER BY date DESC, pr_id DESC";
        if ($limit) $sql .= ' LIMIT ' . $limit;
        return Database::fetchAll($sql);
    }

    public static function imagesFor(int $prId): array
    {
        return Database::fetchAll(
            "SELECT pr_img_id, pr_all_images FROM press_release_images WHERE pr_id = :id ORDER BY pr_img_id",
            ['id' => $prId]
        );
    }

    public static function addImage(int $prId, string $path): int
    {
        return Database::insert('press_release_images', [
            'pr_id'         => $prId,
            'pr_all_images' => $path,
        ]);
    }

    public static function deleteImage(int $imageId): bool
    {
        $row = Database::fetch("SELECT pr_all_images FROM press_release_images WHERE pr_img_id = :id", ['id' => $imageId]);
        if (!$row) return false;
        Database::delete('press_release_images', 'pr_img_id = :id', ['id' => $imageId]);
        FileUpload::delete($row['pr_all_images']);
        return true;
    }

    public static function deleteWithImages(int $prId): void
    {
        $p = self::find($prId);
        if (!$p) return;
        foreach (self::imagesFor($prId) as $img) FileUpload::delete($img['pr_all_images']);
        Database::delete('press_release_images', 'pr_id = :id', ['id' => $prId]);
        if (!empty($p['cover_image'])) FileUpload::delete($p['cover_image']);
        Database::delete('press_release_master', 'pr_id = :id', ['id' => $prId]);
    }
}
