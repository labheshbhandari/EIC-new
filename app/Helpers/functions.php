<?php

use App\Core\Csrf;
use App\Core\Env;
use App\Core\Session;

if (!function_exists('env')) {
    function env(string $key, mixed $default = null): mixed
    {
        $value = Env::get($key, $default);
        if (is_string($value)) {
            $lower = strtolower($value);
            if ($lower === 'true') return true;
            if ($lower === 'false') return false;
            if ($lower === 'null') return null;
            if ($lower === '') return $default;
        }
        return $value;
    }
}

if (!function_exists('config')) {
    function config(string $path, mixed $default = null): mixed
    {
        static $cache = [];
        $segments = explode('.', $path);
        $file = array_shift($segments);
        if (!isset($cache[$file])) {
            $configPath = dirname(__DIR__, 2) . '/config/' . $file . '.php';
            $cache[$file] = is_file($configPath) ? require $configPath : [];
        }
        $value = $cache[$file];
        foreach ($segments as $key) {
            if (!is_array($value) || !array_key_exists($key, $value)) {
                return $default;
            }
            $value = $value[$key];
        }
        return $value;
    }
}

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        $base = rtrim(config('app.url'), '/');
        return $base . '/' . ltrim($path, '/');
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return url('assets/' . ltrim($path, '/'));
    }
}

if (!function_exists('upload_url')) {
    function upload_url(string $path): string
    {
        return url('uploads/' . ltrim($path, '/'));
    }
}

if (!function_exists('legacy_asset')) {
    function legacy_asset(string $path): string
    {
        $base = rtrim((string) env('LEGACY_ASSET_URL', 'http://localhost/exim_integrated_club'), '/');
        return $base . '/' . ltrim($path, '/');
    }
}

if (!function_exists('image_url')) {
    /**
     * Resolve an image path stored in the legacy DB to a usable URL.
     *
     * Rules:
     *  - empty / suspicious / known-malware filename → SVG placeholder data URI
     *  - absolute URL (http(s)://) → returned as-is
     *  - relative path → prefixed with old site root, with each segment URL-encoded
     */
    function image_url(?string $path, string $fallback = 'photo'): string
    {
        $placeholder = image_placeholder($fallback);
        if ($path === null || trim($path) === '') {
            return $placeholder;
        }

        $clean = trim($path);

        // Reject anything containing risky tokens anywhere in the filename
        // (catches malware like "2.php<?.jpg", "shell.phtml.png", etc.)
        if (preg_match('/<|>|\.\.|\\\\|\.(php|phtml|phar|phps|pl|py|cgi|asp|jsp|sh|exe)\b/i', $clean)) {
            return $placeholder;
        }

        // Allow only safe-looking file extensions in the final segment
        $segments = explode('/', $clean);
        $filename = end($segments);
        if (!preg_match('/\.(jpg|jpeg|png|gif|webp|svg|bmp|avif|pdf|mp4|webm)$/i', $filename)) {
            return $placeholder;
        }

        // Absolute URL passes through (event_master sometimes has full https URLs)
        if (preg_match('#^https?://#i', $clean)) {
            // Best-effort: re-encode unsafe chars in path portion only
            return preg_replace_callback('#^(https?://[^/]+)(/.*)$#', function ($m) {
                $parts = explode('/', $m[2]);
                $encoded = array_map(fn($s) => $s === '' ? '' : rawurlencode(rawurldecode($s)), $parts);
                return $m[1] . implode('/', $encoded);
            }, $clean);
        }

        $rel = ltrim($clean, '/');

        // Strip a leading "admin/" if present — the local /public/legacy/ tree is
        // flat (upload/..., assets/images/...) so the admin/ prefix isn't used.
        if (str_starts_with(strtolower($rel), 'admin/')) {
            $rel = substr($rel, 6);
        }

        // URL-encode each path segment so spaces, parens, etc. are safe
        $segments = explode('/', $rel);
        $encoded  = array_map(fn($s) => $s === '' ? '' : rawurlencode(rawurldecode($s)), $segments);
        $encodedRel = implode('/', $encoded);

        $lower = strtolower($rel);
        // Legacy folder convention (public/legacy/upload/..., public/legacy/assets/...)
        if (str_starts_with($lower, 'upload/') || str_starts_with($lower, 'assets/')) {
            $base = rtrim((string) env('LEGACY_ASSET_URL', url('/legacy')), '/');
            return $base . '/' . $encodedRel;
        }

        // Otherwise treat as an admin-uploaded path under public/uploads/
        return url('/uploads/' . $encodedRel);
    }
}

if (!function_exists('image_placeholder')) {
    /**
     * Inline SVG placeholder so <img> tags never look broken.
     * `kind` selects a styled gradient background (photo|news|gallery|event|press).
     */
    function image_placeholder(string $kind = 'photo'): string
    {
        $gradients = [
            'photo'   => ['#0B1F3A', '#00C8A8'],
            'news'    => ['#0B1F3A', '#F5A623'],
            'gallery' => ['#102A4F', '#00C8A8'],
            'event'   => ['#0B1F3A', '#1FE0BF'],
            'press'   => ['#0B1F3A', '#DA8F12'],
            'member'  => ['#0B1F3A', '#00A88E'],
        ];
        [$c1, $c2] = $gradients[$kind] ?? $gradients['photo'];
        $svg = <<<SVG
<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 800 500'>
  <defs>
    <linearGradient id='g' x1='0' y1='0' x2='1' y2='1'>
      <stop offset='0%' stop-color='{$c1}'/>
      <stop offset='100%' stop-color='{$c2}'/>
    </linearGradient>
  </defs>
  <rect width='800' height='500' fill='url(#g)'/>
  <g fill='rgba(255,255,255,0.16)' stroke='rgba(255,255,255,0.25)' stroke-width='2'>
    <path d='M400 150 L520 220 L520 360 L400 430 L280 360 L280 220 Z' fill='none'/>
    <text x='400' y='305' text-anchor='middle' font-family='Arial' font-size='48' font-weight='700' fill='rgba(255,255,255,0.45)'>EIC</text>
  </g>
</svg>
SVG;
        return 'data:image/svg+xml;utf8,' . rawurlencode($svg);
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return Csrf::field();
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return Csrf::token();
    }
}

if (!function_exists('old')) {
    function old(string $key, mixed $default = ''): string
    {
        return e(Session::old($key, $default));
    }
}

if (!function_exists('errors')) {
    function errors(): array
    {
        return Session::errors();
    }
}

if (!function_exists('error_for')) {
    function error_for(string $field): ?string
    {
        $errors = Session::errors();
        return $errors[$field][0] ?? null;
    }
}

if (!function_exists('flash')) {
    function flash(string $key, mixed $value = null): mixed
    {
        return Session::flash($key, $value);
    }
}

if (!function_exists('current_url')) {
    function current_url(): string
    {
        return $_SERVER['REQUEST_URI'] ?? '/';
    }
}

if (!function_exists('is_active')) {
    function is_active(string $segment): bool
    {
        return str_contains(current_url(), $segment);
    }
}

if (!function_exists('format_date')) {
    function format_date(?string $date, string $format = 'd M Y'): string
    {
        if (!$date || $date === '0000-00-00' || $date === '0000-00-00 00:00:00') {
            return '';
        }
        $ts = strtotime($date);
        return $ts ? date($format, $ts) : '';
    }
}

if (!function_exists('str_excerpt')) {
    function str_excerpt(?string $text, int $length = 150): string
    {
        if (!$text) return '';
        $clean = strip_tags($text);
        if (mb_strlen($clean) <= $length) return $clean;
        return mb_substr($clean, 0, $length) . '…';
    }
}

if (!function_exists('initials')) {
    function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name));
        $first = mb_substr($parts[0] ?? '', 0, 1);
        $last  = mb_substr($parts[count($parts) - 1] ?? '', 0, 1);
        return strtoupper($first . $last);
    }
}
