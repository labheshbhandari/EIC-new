<?php

namespace App\Core;

class View
{
    private static ?string $layout = null;
    private static array $sections = [];
    private static ?string $currentSection = null;

    public static function render(string $view, array $data = []): string
    {
        $viewPath = __DIR__ . '/../Views/' . str_replace('.', '/', $view) . '.php';
        if (!is_file($viewPath)) {
            throw new \RuntimeException("View not found: {$view} ({$viewPath})");
        }

        self::$layout = null;
        self::$sections = [];

        extract($data, EXTR_SKIP);
        ob_start();
        include $viewPath;
        $content = ob_get_clean();

        if (self::$layout !== null) {
            $layoutPath = __DIR__ . '/../Views/' . str_replace('.', '/', self::$layout) . '.php';
            if (!is_file($layoutPath)) {
                throw new \RuntimeException("Layout not found: " . self::$layout);
            }
            // Only set 'content' from the outer buffer if the view didn't explicitly
            // define a 'content' section via View::section('content') / endSection()
            if (!isset(self::$sections['content'])) {
                self::$sections['content'] = $content;
            }
            extract($data, EXTR_SKIP);
            ob_start();
            include $layoutPath;
            $content = ob_get_clean();
        }

        // consume any flash data once a page is fully rendered
        Session::consumeFlash();

        return $content;
    }

    public static function extend(string $layout): void
    {
        self::$layout = $layout;
    }

    public static function section(string $name): void
    {
        self::$currentSection = $name;
        ob_start();
    }

    public static function endSection(): void
    {
        if (self::$currentSection === null) return;
        self::$sections[self::$currentSection] = ob_get_clean();
        self::$currentSection = null;
    }

    public static function yield(string $name, string $default = ''): string
    {
        return self::$sections[$name] ?? $default;
    }

    public static function include(string $view, array $data = []): string
    {
        $viewPath = __DIR__ . '/../Views/' . str_replace('.', '/', $view) . '.php';
        if (!is_file($viewPath)) {
            throw new \RuntimeException("View not found: {$view}");
        }
        extract($data, EXTR_SKIP);
        ob_start();
        include $viewPath;
        return ob_get_clean();
    }
}
