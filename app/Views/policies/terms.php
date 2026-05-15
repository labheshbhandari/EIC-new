<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<?php $heading = 'Terms & Conditions'; $subheading = 'The rules of using Exim Integrated Club services and platform.'; ?>
<?php require __DIR__ . '/_layout.php'; ?>

<section class="section">
    <div class="container-eic max-w-4xl space-y-5" style="color: var(--text-soft); line-height: 1.7;">
        <p>By using eximintegratedclub.com, you agree to these terms. Please read them carefully.</p>

        <h2 class="font-display font-bold text-2xl mt-10 mb-4" style="color: var(--text);">Acceptance</h2>
        <p>Accessing or using the platform constitutes acceptance of these terms. If you do not agree, please do not use the site.</p>

        <h2 class="font-display font-bold text-2xl mt-10 mb-4" style="color: var(--text);">Membership</h2>
        <ul class="space-y-2 list-disc pl-6">
            <li>You must provide accurate registration details. Misrepresentation may lead to account suspension.</li>
            <li>Membership is personal and non-transferable.</li>
            <li>We reserve the right to suspend or terminate accounts that violate these terms.</li>
        </ul>

        <h2 class="font-display font-bold text-2xl mt-10 mb-4" style="color: var(--text);">Acceptable use</h2>
        <ul class="space-y-2 list-disc pl-6">
            <li>No spamming, harassment, or abuse of fellow members.</li>
            <li>No uploading malware, illegal content, or content that infringes copyright.</li>
            <li>No automated scraping or unauthorized access attempts.</li>
        </ul>

        <h2 class="font-display font-bold text-2xl mt-10 mb-4" style="color: var(--text);">Events &amp; payments</h2>
        <p>Event registration may require fees. Payments are processed by trusted gateways. See our <a href="<?= url('/refunds') ?>" style="color: var(--accent);">Refunds &amp; Cancellations</a> policy for details.</p>

        <h2 class="font-display font-bold text-2xl mt-10 mb-4" style="color: var(--text);">Limitation of liability</h2>
        <p>The platform is provided "as is". We are not liable for indirect or consequential losses arising from use or inability to use the service.</p>

        <h2 class="font-display font-bold text-2xl mt-10 mb-4" style="color: var(--text);">Changes</h2>
        <p>We may update these terms from time to time. Material changes will be communicated via email or site banner.</p>

        <h2 class="font-display font-bold text-2xl mt-10 mb-4" style="color: var(--text);">Governing law</h2>
        <p>These terms are governed by the laws of India. Any disputes are subject to the jurisdiction of courts in Pune, Maharashtra.</p>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
