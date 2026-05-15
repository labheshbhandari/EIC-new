<?php
ob_start();
?>
<p style="font-size:16px;">Dear <strong><?= e($name) ?></strong>,</p>

<p>Thank you for registering for the <strong>Networking Dinner</strong> at <strong><?= e($event['name']) ?></strong>. Your seat is confirmed.</p>

<div style="background:#f4f6fa;border:1px solid #ddd;border-radius:8px;padding:20px;text-align:center;margin:24px 0;">
    <p style="margin:0 0 8px;font-size:13px;color:#555;">Your Registration ID</p>
    <p style="margin:0;font-size:26px;font-weight:bold;color:#0B1F3A;letter-spacing:2px;"><?= e($regNo) ?></p>
</div>

<table width="100%" cellpadding="8" cellspacing="0" style="border-collapse:collapse;font-size:14px;margin:18px 0;border:1px solid #e2e2e2;">
    <tr><td colspan="2" style="background:#0B1F3A;color:#fff;font-weight:bold;font-size:14px;padding:8px 12px;">Payment Details</td></tr>
    <tr><td style="border-top:1px solid #e2e2e2;background:#fafafa;font-weight:bold;width:160px;">Status</td>
        <td style="border-top:1px solid #e2e2e2;color:#00A88E;font-weight:bold;">SUCCESS</td></tr>
    <tr><td style="border-top:1px solid #e2e2e2;background:#fafafa;font-weight:bold;">Amount Paid</td>
        <td style="border-top:1px solid #e2e2e2;">₹ <?= number_format((int) ($amount ?? 0)) ?></td></tr>
    <tr><td style="border-top:1px solid #e2e2e2;background:#fafafa;font-weight:bold;">Transaction ID</td>
        <td style="border-top:1px solid #e2e2e2;font-family:monospace;font-size:12px;"><?= e($paymentId ?? '') ?></td></tr>
    <tr><td style="border-top:1px solid #e2e2e2;background:#fafafa;font-weight:bold;">Date / Time</td>
        <td style="border-top:1px solid #e2e2e2;"><?= e($paymentDate ?? date('d M Y, h:i A')) ?></td></tr>
</table>

<div style="background:#f4f6fa;border:1px solid #ddd;border-radius:8px;padding:20px;text-align:center;margin:24px 0;">
    <p style="margin:0 0 12px;font-weight:bold;font-size:15px;color:#0B1F3A;">Your Event Entry QR Code</p>
    <img src="<?= e($qrUrl) ?>" width="180" height="180" alt="QR Code"
         style="display:block;margin:0 auto;border:3px solid #0B1F3A;border-radius:6px;padding:4px;background:#fff;" />
    <p style="margin:14px 0 6px;">
        <a href="<?= e($downloadUrl) ?>" style="display:inline-block;background:#0B1F3A;color:#fff;padding:10px 24px;border-radius:5px;text-decoration:none;font-size:14px;font-weight:bold;">
            ⬇ Download QR Code
        </a>
    </p>
    <p style="margin:10px 0 0;font-size:12px;color:#c0392b;font-weight:bold;">
        Please carry your QR Code or Registration ID for entry at the event.
    </p>
</div>

<table width="100%" cellpadding="6" cellspacing="0" style="border-collapse:collapse;font-size:14px;margin:18px 0;">
    <tr><td style="border:1px solid #e2e2e2;background:#fafafa;font-weight:bold;width:140px;">Date</td>
        <td style="border:1px solid #e2e2e2;"><?= e($event['date_display']) ?></td></tr>
    <tr><td style="border:1px solid #e2e2e2;background:#fafafa;font-weight:bold;">Dinner Time</td>
        <td style="border:1px solid #e2e2e2;"><?= e($event['dinner_time']) ?></td></tr>
    <tr><td style="border:1px solid #e2e2e2;background:#fafafa;font-weight:bold;">Venue</td>
        <td style="border:1px solid #e2e2e2;">
            <?= e($event['venue']) ?>
            <?php if (!empty($event['maps'])): ?>
                <br><a href="<?= e($event['maps']) ?>" style="color:#00A88E;">View on Google Maps →</a>
            <?php endif; ?>
        </td></tr>
</table>

<p style="margin-top:24px;">See you there!</p>
<p>Warm regards,<br><strong>Team Exim Integrated Club</strong></p>
<?php
$body = ob_get_clean();
$title = 'Dinner Registration Confirmation';
require __DIR__ . '/_layout.php';
?>
