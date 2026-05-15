<?php
/**
 * One-shot OPcache reset.
 *
 * Hit this URL once after editing PHP files to force PHP to reload them
 * without needing to restart Apache:
 *
 *   http://localhost/exim_integrated_club_refined/opcache-reset.php
 *
 * Restricted to localhost so it can't be abused remotely. Safe to leave in
 * place during local development; delete before deploying anywhere public.
 */

declare(strict_types=1);

$ip = $_SERVER['REMOTE_ADDR'] ?? '';
if (!in_array($ip, ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit('Forbidden');
}

header('Content-Type: text/plain; charset=utf-8');

if (function_exists('opcache_reset')) {
    $result = opcache_reset();
    echo $result ? "OPcache reset OK.\n" : "OPcache reset returned false (cache may be disabled).\n";
} else {
    echo "OPcache extension not loaded — nothing to reset.\n";
}

if (function_exists('apcu_clear_cache')) {
    apcu_clear_cache();
    echo "APCu cache cleared.\n";
}

clearstatcache(true);
echo "Stat cache cleared.\n";
echo "\nDone — go back and reload your page.\n";
