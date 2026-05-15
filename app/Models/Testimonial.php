<?php

namespace App\Models;

class Testimonial extends Model
{
    protected static string $table = 'appreciation_master';

    public static function approved(int $limit = 6): array
    {
        return \App\Core\Database::fetchAll(
            "SELECT id, from_person, to_person, description, created_at
             FROM appreciation_master
             WHERE status = '1' AND description IS NOT NULL AND description != ''
             ORDER BY id DESC LIMIT " . (int) $limit
        );
    }
}
