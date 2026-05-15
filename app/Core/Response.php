<?php

namespace App\Core;

class Response
{
    public static function redirect(string $url, int $status = 302): never
    {
        header('Location: ' . $url, true, $status);
        exit;
    }

    public static function back(): never
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? config('app.url');
        self::redirect($referer);
    }

    public static function json(mixed $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public static function abort(int $status, string $message = ''): never
    {
        http_response_code($status);
        if ($status === 404) {
            echo View::render('errors/404', ['message' => $message]);
        } elseif ($status === 403) {
            echo View::render('errors/403', ['message' => $message]);
        } else {
            echo View::render('errors/500', ['message' => $message]);
        }
        exit;
    }
}
