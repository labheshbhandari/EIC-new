<?php

namespace App\Core;

/**
 * Minimal Razorpay client — order creation + signature verification.
 * Uses cURL directly (no SDK dependency).
 */
class Razorpay
{
    private const API = 'https://api.razorpay.com/v1';

    public static function publicKey(): string
    {
        return (string) env('RAZORPAY_KEY_ID', '');
    }

    /**
     * Create an order. Amount is in INR (rupees) — converted to paise here.
     * Returns ['id' => 'order_xxx', 'amount' => 150000, 'currency' => 'INR'] on success,
     * or null on failure.
     */
    public static function createOrder(int $amountInr, string $receipt, string $currency = 'INR'): ?array
    {
        $key    = (string) env('RAZORPAY_KEY_ID', '');
        $secret = (string) env('RAZORPAY_KEY_SECRET', '');
        if ($key === '' || $secret === '') {
            Logger::warn('Razorpay keys not configured.');
            return null;
        }

        $payload = json_encode([
            'amount'   => $amountInr * 100,
            'currency' => $currency,
            'receipt'  => $receipt,
            'payment_capture' => 1,
        ]);

        $ch = curl_init(self::API . '/orders');
        curl_setopt_array($ch, [
            CURLOPT_USERPWD        => $key . ':' . $secret,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_SSL_VERIFYPEER => false, // dev convenience
        ]);
        $resp = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $data = json_decode((string) $resp, true) ?: [];
        if ($code !== 200 || empty($data['id'])) {
            Logger::warn("Razorpay create-order failed (HTTP {$code}): " . substr((string) $resp, 0, 300));
            return null;
        }
        return $data;
    }

    /**
     * Verify the signature returned by the Razorpay JS handler.
     * `expected = HMAC_SHA256(order_id + '|' + payment_id, secret)`
     */
    public static function verifySignature(string $orderId, string $paymentId, string $signature): bool
    {
        $secret = (string) env('RAZORPAY_KEY_SECRET', '');
        if ($secret === '' || $signature === '') return false;
        $expected = hash_hmac('sha256', $orderId . '|' . $paymentId, $secret);
        return hash_equals($expected, $signature);
    }

    /**
     * Verify a webhook signature (raw payload + secret + Razorpay-Signature header).
     */
    public static function verifyWebhook(string $rawPayload, string $signature): bool
    {
        $whSecret = (string) env('RAZORPAY_WEBHOOK_SECRET', '');
        if ($whSecret === '' || $signature === '') return false;
        $expected = hash_hmac('sha256', $rawPayload, $whSecret);
        return hash_equals($expected, $signature);
    }
}
