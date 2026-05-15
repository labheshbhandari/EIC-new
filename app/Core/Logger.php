<?php

namespace App\Core;

class Logger
{
    public static function info(string $msg): void  { self::write('INFO',  $msg); }
    public static function warn(string $msg): void  { self::write('WARN',  $msg); }
    public static function error(string $msg): void { self::write('ERROR', $msg); }

    private static function write(string $level, string $msg): void
    {
        $line = sprintf("[%s] %s: %s\n", date('Y-m-d H:i:s'), $level, $msg);
        $path = BASE_PATH . '/storage/logs/app-' . date('Y-m-d') . '.log';
        @file_put_contents($path, $line, FILE_APPEND);
    }
}
