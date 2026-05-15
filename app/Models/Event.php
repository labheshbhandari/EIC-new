<?php

namespace App\Models;

use App\Core\Database;

class Event extends Model
{
    protected static string $table = 'event_master';
    protected static string $primaryKey = 'event_id';

    public static function active(int $limit = 0): array
    {
        $sql = "SELECT * FROM event_master WHERE event_status = '1' ORDER BY event_id DESC";
        if ($limit) $sql .= ' LIMIT ' . $limit;
        return Database::fetchAll($sql);
    }

    public static function findActive(int $id): ?array
    {
        return Database::fetch(
            "SELECT * FROM event_master WHERE event_id = :id LIMIT 1",
            ['id' => $id]
        );
    }

    public static function deleteWithImage(int $eventId): void
    {
        $e = self::find($eventId);
        if (!$e) return;
        if (!empty($e['event_image'])) \App\Core\FileUpload::delete($e['event_image']);
        // Galleries that pointed to this event lose their link (event_id NULL on cascade isn't set,
        // so we just keep the gallery; admin can re-link via gallery edit)
        Database::query('UPDATE gallery_master SET event_id = NULL WHERE event_id = :id', ['id' => $eventId]);
        Database::delete('event_master', 'event_id = :id', ['id' => $eventId]);
    }
}
