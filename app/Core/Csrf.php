<?php

namespace App\Core;

class Csrf
{
    public static function token(): string
    {
        if (!Session::has('_csrf_token')) {
            Session::set('_csrf_token', bin2hex(random_bytes(32)));
        }
        return Session::get('_csrf_token');
    }

    public static function field(): string
    {
        return '<input type="hidden" name="_token" value="' . htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8') . '">';
    }

    public static function verify(?string $token): bool
    {
        $stored = Session::get('_csrf_token');
        if (!$stored || !$token) return false;
        return hash_equals($stored, $token);
    }

    public static function rotate(): void
    {
        Session::set('_csrf_token', bin2hex(random_bytes(32)));
    }

    public static function check(): void
    {
        if (Request::method() === 'GET') return;
        $token = Request::input('_token') ?? Request::header('X-CSRF-TOKEN');
        if (!self::verify($token)) {
            http_response_code(419);
            if (Request::expectsJson()) {
                Response::json(['error' => 'CSRF token mismatch.'], 419);
            }
            echo View::render('errors/419');
            exit;
        }
    }
}
