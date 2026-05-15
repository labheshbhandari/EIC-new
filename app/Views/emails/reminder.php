<?php
ob_start();
?>
<p style="font-size:18px;font-weight:bold;color:#0B1F3A;">Just <?= e($countdown) ?> to go!</p>

<p>Dear <strong><?= e($name) ?></strong>,</p>

<p>This is a friendly reminder that your <strong><?= e($eventType) ?></strong> for <strong><?= e($event['name']) ?></strong> is coming up.</p>

<table width="100%" cellpadding="6" cellspacing="0" style="border-collapse:collapse;font-size:14px;margin:18px 0;">
    <tr><td style="border:1px solid #e2e2e2;background:#fafafa;font-weight:bold;width:140px;">Reg ID</td>
        <td style="border:1px solid #e2e2e2;font-family:monospace;font-weight:bold;color:#0B1F3A;"><?= e($regNo) ?></td></tr>
    <tr><td style="border:1px solid #e2e2e2;background:#fafafa;font-weight:bold;">Date</td>
        <td style="border:1px solid #e2e2e2;"><?= e($event['date_display']) ?></td></tr>
    <tr><td style="border:1px solid #e2e2e2;background:#fafafa;font-weight:bold;">Time</td>
        <td style="border:1px solid #e2e2e2;">
            <?= e($eventType === 'Networking Dinner' ? $event['dinner_time'] : $event['exhibition_time']) ?>
        </td></tr>
    <tr><td style="border:1px solid #e2e2e2;background:#fafafa;font-weight:bold;">Venue</td>
        <td style="border:1px solid #e2e2e2;">
            <?= e($event['venue']) ?>
            <?php if (!empty($event['maps'])): ?>
                <br><a href="<?= e($event['maps']) ?>" style="color:#00A88E;">Get directions →</a>
            <?php endif; ?>
        </td></tr>
</table>

<div style="background:#fff7e6;border:1px solid #f5a623;border-radius:8px;padding:14px 18px;margin:18px 0;color:#7b5300;font-size:13px;">
    <strong>Note:</strong> Your QR code was sent in your original confirmation email — please have it ready at the venue entrance.
</div>

<p>Looking forward to seeing you!</p>
<p>Warm regards,<br><strong>Team Exim Integrated Club</strong></p>
<?php
$body = ob_get_clean();
$title = "Reminder: {$event['name']} – {$countdown} to go";
require __DIR__ . '/_layout.php';
?>
