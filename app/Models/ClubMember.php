<?php

namespace App\Models;

use App\Core\Database;

class ClubMember extends Model
{
    protected static string $table = 'club_member';

    public static function findByEmail(string $email): ?array
    {
        return Database::fetch(
            'SELECT * FROM club_member WHERE p_email = :e_personal OR c_email = :e_company LIMIT 1',
            ['e_personal' => $email, 'e_company' => $email]
        );
    }

    public static function findByMobile(string $mobile): ?array
    {
        return Database::fetch(
            'SELECT * FROM club_member WHERE pmobile = :m_personal OR cmobile = :m_company LIMIT 1',
            ['m_personal' => $mobile, 'm_company' => $mobile]
        );
    }

    public static function nextEximId(): string
    {
        $last = Database::fetchColumn("SELECT eximid FROM club_member WHERE eximid LIKE 'EIC%' ORDER BY id DESC LIMIT 1");
        $num = $last ? (int) substr($last, 3) : 0;
        return 'EIC' . str_pad((string) ($num + 1), 9, '0', STR_PAD_LEFT);
    }

    public static function activeCount(): int
    {
        return self::count('status = 1');
    }

    public static function countByCity(): array
    {
        return Database::fetchAll(
            "SELECT city_port, COUNT(*) as count
             FROM club_member WHERE status = 1
             GROUP BY city_port ORDER BY count DESC LIMIT 12"
        );
    }

    public static function recent(int $limit = 6): array
    {
        return Database::fetchAll(
            "SELECT id, eximid, f_name, m_name, l_name, c_name, city_port, work_type, profile_image
             FROM club_member WHERE status = 1
             ORDER BY id DESC LIMIT " . (int) $limit
        );
    }
}
