<?php
/**
 * Shared HTML email shell — uses inline styles only (best practice for email clients).
 * Vars: $title, $body (raw HTML)
 */
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'EIC') ?></title>
</head>
<body style="margin:0;padding:0;background:#f4f6fa;font-family:Arial,Helvetica,sans-serif;color:#222;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f6fa;padding:24px 0;">
        <tr><td align="center">
            <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,.06);">
                <tr><td style="background:#0B1F3A;padding:24px 28px;color:#fff;">
                    <table width="100%"><tr>
                        <td style="font-family:'Plus Jakarta Sans',Arial,sans-serif;font-size:18px;font-weight:700;color:#fff;">
                            EXIM INTEGRATED CLUB
                        </td>
                        <td align="right" style="color:#00C8A8;font-size:12px;letter-spacing:1px;text-transform:uppercase;">
                            Pune Event · June 2026
                        </td>
                    </tr></table>
                </td></tr>
                <tr><td style="padding:30px 28px;font-size:14px;line-height:1.6;color:#222;">
                    <?= $body ?? '' ?>
                </td></tr>
                <tr><td style="background:#0B1F3A;padding:18px 28px;color:#aab;font-size:12px;text-align:center;">
                    © <?= date('Y') ?> Exim Integrated Club · <a href="https://eximintegratedclub.com" style="color:#00C8A8;text-decoration:none;">eximintegratedclub.com</a>
                </td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
