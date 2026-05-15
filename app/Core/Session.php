<?php

namespace App\Core;

class Session
{
    public static function start(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            $cfg = config('app.session');
            session_set_cookie_params([
                'lifetime' => $cfg['lifetime'] * 60,
                'path' => '/',
                'secure' => $cfg['secure'],
                'httponly' => $cfg['httponly'],
                'samesite' => $cfg['samesite'],
            ]);
            session_name('EICSESSID');
            session_start();
            // Regenerate ID once per session for fixation protection
            if (empty($_SESSION['_initialized'])) {
                session_regenerate_id(true);
                $_SESSION['_initialized'] = true;
                $_SESSION['_created_at'] = time();
            }
        }
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public static function has(string $key): bool
    {
        return array_key_exists($key, $_SESSION);
    }

    public static function forget(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public static function flush(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']);
        }
        session_destroy();
    }

    public static function regenerate(): void
    {
        session_regenerate_id(true);
    }

    public static function flash(string $key, mixed $value = null): mixed
    {
        if ($value === null) {
            $val = $_SESSION['_flash'][$key] ?? null;
            unset($_SESSION['_flash'][$key]);
            return $val;
        }
        $_SESSION['_flash'][$key] = $value;
        return null;
    }

    public static function flashOld(array $input): void
    {
        $_SESSION['_flash']['_old'] = $input;
    }

    public static function flashErrors(array $errors): void
    {
        $_SESSION['_flash']['_errors'] = $errors;
    }

    public static function old(string $key, mixed $default = ''): mixed
    {
        return $_SESSION['_flash']['_old'][$key] ?? $default;
    }

    public static function errors(): array
    {
        return $_SESSION['_flash']['_errors'] ?? [];
    }

    public static function consumeFlash(): void
    {
        unset($_SESSION['_flash']);
    }
}
