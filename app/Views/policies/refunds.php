<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<?php $heading = 'Refunds & Cancellations'; $subheading = 'Our policy on refunds and event cancellations.'; ?>
<?php require __DIR__ . '/_layout.php'; ?>

<section class="section">
    <div class="container-eic max-w-4xl space-y-5" style="color: var(--text-soft); line-height: 1.7;">
        <h2 class="font-display font-bold text-2xl mb-4" style="color: var(--text);">Event registration</h2>
        <p>Most of our events are complimentary for club members. For paid events (training, workshops, exhibitions, dinners):</p>

        <ul class="space-y-2 list-disc pl-6">
            <li><strong style="color: var(--text);">Cancellation 14+ days before the event:</strong> 100% refund (less payment-gateway fees).</li>
            <li><strong style="color: var(--text);">Cancellation 7–13 days before the event:</strong> 50% refund.</li>
            <li><strong style="color: var(--text);">Cancellation less than 7 days:</strong> No refund, but the registration may be transferred to a colleague at no extra charge.</li>
            <li><strong style="color: var(--text);">No-show:</strong> No refund.</li>
        </ul>

        <h2 class="font-display font-bold text-2xl mt-10 mb-4" style="color: var(--text);">Stall bookings</h2>
        <p>Stall booking fees for exhibitions are non-refundable once the stall plan has been published, but may be transferred to your nominated company subject to organizer approval.</p>

        <h2 class="font-display font-bold text-2xl mt-10 mb-4" style="color: var(--text);">Event cancelled by us</h2>
        <p>If we cancel or reschedule an event, you'll receive a full refund or the option to transfer your registration to a future event of equal or lesser value.</p>

        <h2 class="font-display font-bold text-2xl mt-10 mb-4" style="color: var(--text);">How to request a refund</h2>
        <p>Email <a href="mailto:info@eximintegratedclub.com" style="color: var(--accent);">info@eximintegratedclub.com</a> with your registration details, event name, and reason. Approved refunds are processed back to the original payment method within 7–10 working days.</p>

        <h2 class="font-display font-bold text-2xl mt-10 mb-4" style="color: var(--text);">Membership fees</h2>
        <p>Standard club membership is currently free. If membership becomes paid in the future, refund terms will be communicated at the time of payment.</p>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
