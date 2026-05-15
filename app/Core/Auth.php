<?php

namespace App\Core;

class Auth
{
    public static function attemptMember(string $email, string $password): bool
    {
        $member = Database::fetch(
            'SELECT id, p_email, password_hash, pass, status, locked_until, failed_login_count
             FROM club_member WHERE p_email = :email LIMIT 1',
            ['email' => $email]
        );

        if (!$member) {
            self::logAttempt($email, 'member', false);
            return false;
        }

        if (!empty($member['locked_until']) && strtotime($member['locked_until']) > time()) {
            return false;
        }

        if ((int) $member['status'] !== 1) {
            return false;
        }

        $verified = false;

        if (!empty($member['password_hash'])) {
            $verified = password_verify($password, $member['password_hash']);
        } elseif (!empty($member['pass']) && hash_equals($member['pass'], $password)) {
            // legacy plaintext password — verify and re-hash
            $verified = true;
            Database::update('club_member',
                ['password_hash' => password_hash($password, PASSWORD_ARGON2ID)],
                'id = :id', ['id' => $member['id']]);
        }

        if (!$verified) {
            Database::update('club_member',
                ['failed_login_count' => $member['failed_login_count'] + 1],
                'id = :id', ['id' => $member['id']]);
            self::logAttempt($email, 'member', false);

            // lock after 5 failures
            if ($member['failed_login_count'] + 1 >= 5) {
                Database::update('club_member',
                    ['locked_until' => date('Y-m-d H:i:s', time() + 900)],
                    'id = :id', ['id' => $member['id']]);
            }
            return false;
        }

        // Success
        Session::regenerate();
        Session::set('member_id', (int) $member['id']);
        Session::set('member_email', $member['p_email']);
        Session::set('user_type', 'member');

        Database::update('club_member', [
            'last_login_at' => date('Y-m-d H:i:s'),
            'last_login_ip' => Request::ip(),
            'failed_login_count' => 0,
            'locked_until' => null,
        ], 'id = :id', ['id' => $member['id']]);

        self::logAttempt($email, 'member', true);
        return true;
    }

    public static function attemptAdmin(string $username, string $password): bool
    {
        $admin = Database::fetch(
            'SELECT id, username, password_hash, password, user_role, status, locked_until, failed_login_count
             FROM user_details WHERE username = :u_name OR email = :u_email LIMIT 1',
            ['u_name' => $username, 'u_email' => $username]
        );

        if (!$admin) {
            self::logAttempt($username, 'admin', false);
            return false;
        }

        if (!empty($admin['locked_until']) && strtotime($admin['locked_until']) > time()) {
            return false;
        }

        if ((int) $admin['status'] !== 1) {
            return false;
        }

        $verified = false;

        if (!empty($admin['password_hash'])) {
            $verified = password_verify($password, $admin['password_hash']);
        } elseif (!empty($admin['password']) && hash_equals($admin['password'], $password)) {
            $verified = true;
            Database::update('user_details',
                ['password_hash' => password_hash($password, PASSWORD_ARGON2ID)],
                'id = :id', ['id' => $admin['id']]);
        }

        if (!$verified) {
            Database::update('user_details',
                ['failed_login_count' => $admin['failed_login_count'] + 1],
                'id = :id', ['id' => $admin['id']]);
            self::logAttempt($username, 'admin', false);

            if ($admin['failed_login_count'] + 1 >= 5) {
                Database::update('user_details',
                    ['locked_until' => date('Y-m-d H:i:s', time() + 900)],
                    'id = :id', ['id' => $admin['id']]);
            }
            return false;
        }

        Session::regenerate();
        Session::set('admin_id', (int) $admin['id']);
        Session::set('admin_username', $admin['username']);
        Session::set('admin_role', $admin['user_role']);
        Session::set('user_type', 'admin');

        Database::update('user_details', [
            'last_login_at' => date('Y-m-d H:i:s'),
            'last_login_ip' => Request::ip(),
            'failed_login_count' => 0,
            'locked_until' => null,
        ], 'id = :id', ['id' => $admin['id']]);

        self::logAttempt($username, 'admin', true);
        return true;
    }

    public static function memberId(): ?int
    {
        $id = Session::get('member_id');
        return $id ? (int) $id : null;
    }

    public static function adminId(): ?int
    {
        $id = Session::get('admin_id');
        return $id ? (int) $id : null;
    }

    public static function isMember(): bool
    {
        return Session::get('user_type') === 'member' && self::memberId();
    }

    public static function isAdmin(): bool
    {
        return Session::get('user_type') === 'admin' && self::adminId();
    }

    public static function member(): ?array
    {
        $id = self::memberId();
        if (!$id) return null;
        return Database::fetch('SELECT * FROM club_member WHERE id = :id', ['id' => $id]);
    }

    public static function admin(): ?array
    {
        $id = self::adminId();
        if (!$id) return null;
        return Database::fetch('SELECT * FROM user_details WHERE id = :id', ['id' => $id]);
    }

    public static function logoutMember(): void
    {
        Session::forget('member_id');
        Session::forget('member_email');
        Session::forget('user_type');
        Session::regenerate();
    }

    public static function logoutAdmin(): void
    {
        Session::forget('admin_id');
        Session::forget('admin_username');
        Session::forget('admin_role');
        Session::forget('user_type');
        Session::regenerate();
    }

    private static function logAttempt(string $email, string $type, bool $success): void
    {
        try {
            Database::insert('login_attempts', [
                'email' => $email,
                'ip_address' => Request::ip(),
                'user_type' => $type,
                'success' => $success ? 1 : 0,
                'user_agent' => substr(Request::userAgent(), 0, 500),
            ]);
        } catch (\Throwable $e) {
            // swallow logging failures
        }
    }
}
