<?php

namespace App\Core;

class RateLimit
{
    public static function tooManyAttempts(string $key, int $max, int $windowSeconds): bool
    {
        $threshold = date('Y-m-d H:i:s', time() - $windowSeconds);
        $count = (int) Database::fetchColumn(
            'SELECT COUNT(*) FROM login_attempts
             WHERE (email = :k_email OR ip_address = :k_ip)
               AND success = 0 AND attempted_at > :threshold',
            ['k_email' => $key, 'k_ip' => $key, 'threshold' => $threshold]
        );
        return $count >= $max;
    }

    public static function reset(string $key): void
    {
        Database::query(
            'UPDATE login_attempts SET success = 1
             WHERE email = :k_email OR ip_address = :k_ip',
            ['k_email' => $key, 'k_ip' => $key]
        );
    }
}
