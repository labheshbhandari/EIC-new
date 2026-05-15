<?php
ob_start();
?>
<p style="font-size:16px;">Dear <strong><?= e($contactPerson) ?></strong>,</p>

<p>Thank you for your interest in booking a stall at <strong><?= e($event['name']) ?></strong>.</p>

<p>We've received your application for <strong><?= e($companyName) ?></strong> and our team will reach out within <strong>1–2 working days</strong> with the stall layout, pricing options, and payment instructions.</p>

<div style="background:#fff7e6;border:1px solid #f5a623;border-radius:8px;padding:14px 18px;margin:18px 0;color:#7b5300;font-size:13px;">
    <strong>Important:</strong> Stall booking will be confirmed only after 100% advance payment to Exim Integrated Club (EIC).
</div>

<table width="100%" cellpadding="6" cellspacing="0" style="border-collapse:collapse;font-size:14px;margin:18px 0;">
    <tr><td style="border:1px solid #e2e2e2;background:#fafafa;font-weight:bold;width:140px;">Event Date</td>
        <td style="border:1px solid #e2e2e2;"><?= e($event['date_display']) ?></td></tr>
    <tr><td style="border:1px solid #e2e2e2;background:#fafafa;font-weight:bold;">Venue</td>
        <td style="border:1px solid #e2e2e2;">
            <?= e($event['venue']) ?>
            <?php if (!empty($event['maps'])): ?>
                <br><a href="<?= e($event['maps']) ?>" style="color:#00A88E;">View on Google Maps →</a>
            <?php endif; ?>
        </td></tr>
</table>

<p>If you'd like to discuss specific requirements ahead of our call, reply to this email.</p>

<p>Warm regards,<br><strong>Team Exim Integrated Club</strong></p>
<?php
$body = ob_get_clean();
$title = 'Stall Booking Application Received';
require __DIR__ . '/_layout.php';
?>
