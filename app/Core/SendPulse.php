<?php

namespace App\Core;

/**
 * Minimal SendPulse SMTP API client.
 * Caches the OAuth2 token in the storage cache directory.
 */
class SendPulse
{
    private const TOKEN_URL  = 'https://api.sendpulse.com/oauth/access_token';
    private const SMTP_URL   = 'https://api.sendpulse.com/smtp/emails';
    private const TOKEN_FILE = '/storage/cache/sendpulse_token.json';

    public static function send(string $toEmail, string $toName, string $subject, string $htmlBody, string $textBody = ''): array
    {
        $userId = (string) env('SENDPULSE_USER_ID', '');
        $secret = (string) env('SENDPULSE_SECRET', '');
        $from   = [
            'email' => env('SENDPULSE_FROM_EMAIL', 'noreply@example.com'),
            'name'  => env('SENDPULSE_FROM_NAME', 'EIC'),
        ];

        if ($userId === '' || $secret === '') {
            Logger::warn('SendPulse credentials not configured; email not sent.');
            return ['success' => false, 'reason' => 'not_configured'];
        }

        $token = self::getToken($userId, $secret);
        if (!$token) {
            return ['success' => false, 'reason' => 'auth_failed'];
        }

        $payload = [
            'email' => [
                'subject' => $subject,
                'html'    => base64_encode($htmlBody),
                'text'    => $textBody !== '' ? $textBody : strip_tags($htmlBody),
                'from'    => $from,
                'to'      => [
                    ['email' => $toEmail, 'name' => $toName ?: $toEmail],
                ],
            ],
        ];

        [$body, $code] = self::request('POST', self::SMTP_URL, $payload, $token);
        $data = json_decode($body, true) ?: [];
        $ok   = $code >= 200 && $code < 300 && (($data['result'] ?? false) === true || isset($data['id']));

        if (!$ok) {
            Logger::warn("SendPulse send failed (HTTP {$code}): " . substr($body, 0, 500));
        }
        return ['success' => $ok, 'http_code' => $code, 'response' => $data];
    }

    private static function getToken(string $userId, string $secret): ?string
    {
        $path = BASE_PATH . self::TOKEN_FILE;

        if (is_file($path)) {
            $cached = json_decode((string) file_get_contents($path), true);
            if (is_array($cached) && ($cached['expires_at'] ?? 0) > time() + 60) {
                return (string) $cached['token'];
            }
        }

        [$body, $code] = self::request('POST', self::TOKEN_URL, [
            'grant_type'    => 'client_credentials',
            'client_id'     => $userId,
            'client_secret' => $secret,
        ]);
        $data = json_decode($body, true) ?: [];
        if ($code !== 200 || empty($data['access_token'])) {
            Logger::warn("SendPulse auth failed (HTTP {$code})");
            return null;
        }

        @mkdir(dirname($path), 0755, true);
        file_put_contents($path, json_encode([
            'token'      => $data['access_token'],
            'expires_at' => time() + (int) ($data['expires_in'] ?? 3600),
        ]));
        return $data['access_token'];
    }

    private static function request(string $method, string $url, array $body = [], ?string $token = null): array
    {
        $ch = curl_init($url);
        $headers = ['Content-Type: application/json'];
        if ($token) $headers[] = 'Authorization: Bearer ' . $token;

        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST  => $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_POSTFIELDS     => json_encode($body),
            CURLOPT_SSL_VERIFYPEER => false, // local dev convenience; enable in prod
        ]);
        $resp = (string) curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return [$resp, $code];
    }
}
