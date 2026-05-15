<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<?php $heading = 'Privacy Policy'; $subheading = 'How we collect, use, and protect your data on Exim Integrated Club.'; ?>
<?php require __DIR__ . '/_layout.php'; ?>

<section class="section">
    <div class="container-eic max-w-4xl space-y-5" style="color: var(--text-soft); line-height: 1.7;">
        <p>Exim Integrated Club ("we", "us", "our") respects your privacy and is committed to protecting personal information you share with us. This policy explains what we collect, how we use it, and the choices you have.</p>

        <h2 class="font-display font-bold text-2xl mt-10 mb-4" style="color: var(--text);">Information we collect</h2>
        <ul class="space-y-2 list-disc pl-6">
            <li>Identification: name, company, email, mobile, city, date of birth (during registration).</li>
            <li>Activity data: events attended, gallery uploads, messages sent through our forms.</li>
            <li>Technical data: IP address, browser type, pages visited (used for analytics and security).</li>
        </ul>

        <h2 class="font-display font-bold text-2xl mt-10 mb-4" style="color: var(--text);">How we use it</h2>
        <ul class="space-y-2 list-disc pl-6">
            <li>To process registrations and event bookings.</li>
            <li>To send event invites, newsletters, and important updates (you may unsubscribe anytime).</li>
            <li>To maintain the member directory.</li>
            <li>To improve site security, prevent abuse, and analyze usage patterns.</li>
        </ul>

        <h2 class="font-display font-bold text-2xl mt-10 mb-4" style="color: var(--text);">Sharing</h2>
        <p>We never sell your data. We share information only with: (a) trusted service providers (e.g., payment gateways, email delivery, hosting) bound by confidentiality; (b) legal authorities if required by law.</p>

        <h2 class="font-display font-bold text-2xl mt-10 mb-4" style="color: var(--text);">Cookies</h2>
        <p>We use essential cookies to keep you signed in and to remember your theme preference. We do not use third-party advertising cookies.</p>

        <h2 class="font-display font-bold text-2xl mt-10 mb-4" style="color: var(--text);">Your rights</h2>
        <p>You can request access, correction, or deletion of your personal data anytime by emailing <a href="mailto:info@eximintegratedclub.com" style="color: var(--accent);">info@eximintegratedclub.com</a>.</p>

        <h2 class="font-display font-bold text-2xl mt-10 mb-4" style="color: var(--text);">Security</h2>
        <p>We use industry-standard practices: encrypted password storage (Argon2id), HTTPS connections, prepared SQL statements, CSRF protection, and rate-limited authentication.</p>

        <h2 class="font-display font-bold text-2xl mt-10 mb-4" style="color: var(--text);">Contact</h2>
        <p>For any privacy-related question, write to <a href="mailto:info@eximintegratedclub.com" style="color: var(--accent);">info@eximintegratedclub.com</a>.</p>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
