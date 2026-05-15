<?php

namespace App\Models;

use App\Core\Database;
use App\Core\FileUpload;

class News extends Model
{
    protected static string $table = 'news_master';
    protected static string $primaryKey = 'news_id';

    public static function published(int $limit = 0): array
    {
        $sql = "SELECT * FROM news_master WHERE status = 1 ORDER BY date DESC, news_id DESC";
        if ($limit) $sql .= ' LIMIT ' . $limit;
        return Database::fetchAll($sql);
    }

    public static function imagesFor(int $newsId): array
    {
        return Database::fetchAll(
            "SELECT news_img_id, new_all_images FROM news_master_images WHERE news_id = :id ORDER BY news_img_id",
            ['id' => $newsId]
        );
    }

    public static function addImage(int $newsId, string $path): int
    {
        return Database::insert('news_master_images', [
            'news_id'        => $newsId,
            'new_all_images' => $path,
        ]);
    }

    public static function deleteImage(int $imageId): bool
    {
        $row = Database::fetch("SELECT new_all_images FROM news_master_images WHERE news_img_id = :id", ['id' => $imageId]);
        if (!$row) return false;
        Database::delete('news_master_images', 'news_img_id = :id', ['id' => $imageId]);
        FileUpload::delete($row['new_all_images']);
        return true;
    }

    public static function deleteWithImages(int $newsId): void
    {
        $n = self::find($newsId);
        if (!$n) return;
        foreach (self::imagesFor($newsId) as $img) FileUpload::delete($img['new_all_images']);
        Database::delete('news_master_images', 'news_id = :id', ['id' => $newsId]);
        if (!empty($n['cover_image'])) FileUpload::delete($n['cover_image']);
        Database::delete('news_master', 'news_id = :id', ['id' => $newsId]);
    }
}
