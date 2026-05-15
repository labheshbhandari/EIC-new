<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-20" style="background: var(--gradient-hero); position: relative; overflow: hidden;">
    <div class="hero-blob blob-1"></div>
    <div class="hero-blob blob-2"></div>

    <div class="container-eic relative z-10 max-w-3xl">
        <div class="card glass text-center py-10" data-aos="fade-up">
            <div class="w-20 h-20 mx-auto mb-5 rounded-full flex items-center justify-center"
                 style="background: linear-gradient(135deg, var(--accent), var(--highlight)); color: white;">
                <i data-lucide="check" class="w-10 h-10"></i>
            </div>

            <span class="pill mb-3"><?= e($eventType) ?></span>
            <h1 class="font-display font-extrabold text-3xl sm:text-4xl mt-2 mb-3">You're confirmed!</h1>
            <p class="max-w-lg mx-auto" style="color: var(--text-soft);">
                Thank you, <strong style="color: var(--text);"><?= e($reg['name']) ?></strong>. Your registration for <strong><?= e($event['name']) ?></strong> has been received. We've also emailed your QR pass to <strong style="color: var(--text);"><?= e($reg['email']) ?></strong>.
            </p>

            <div class="mt-7 inline-block surface-2 px-6 py-3 rounded-xl">
                <div class="text-xs uppercase tracking-wider font-semibold" style="color: var(--text-muted);">Your Registration ID</div>
                <div class="font-display font-extrabold text-3xl mt-1" style="color: var(--accent);"><?= e($reg['reg_no']) ?></div>
            </div>

            <div class="mt-7 inline-block">
                <img src="<?= e($qrUrl) ?>" alt="QR pass for <?= e($reg['reg_no']) ?>"
                     class="w-48 h-48 rounded-xl mx-auto" style="border: 3px solid var(--accent); padding: 4px; background: white;">
                <div class="mt-4">
                    <a href="<?= e($downloadUrl) ?>" class="btn btn-accent">
                        <i data-lucide="download" class="w-4 h-4"></i> Download QR
                    </a>
                </div>
            </div>

            <p class="mt-6 text-sm font-semibold" style="color: #C0392B;">
                Please carry this QR code or your Registration ID for entry at the event.
            </p>

            <div class="mt-8 grid sm:grid-cols-2 gap-4 text-left max-w-xl mx-auto">
                <div class="surface-2 p-4">
                    <div class="text-xs uppercase tracking-wider font-semibold" style="color: var(--text-muted);">Date</div>
                    <div class="font-semibold mt-1"><?= e($event['date_display']) ?></div>
                </div>
                <div class="surface-2 p-4">
                    <div class="text-xs uppercase tracking-wider font-semibold" style="color: var(--text-muted);">Time</div>
                    <div class="font-semibold mt-1">
                        <?php if ($eventType === 'Evening Dinner Registration'): ?>
                            <?= e($event['dinner_time']) ?>
                        <?php else: ?>
                            <?= e($event['exhibition_time']) ?>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="surface-2 p-4 sm:col-span-2">
                    <div class="text-xs uppercase tracking-wider font-semibold" style="color: var(--text-muted);">Venue</div>
                    <div class="font-semibold mt-1"><?= e($event['venue']) ?></div>
                    <?php if (!empty($event['maps'])): ?>
                        <a href="<?= e($event['maps']) ?>" target="_blank" rel="noopener" class="text-sm mt-1 inline-block" style="color: var(--accent);">
                            View on Google Maps →
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mt-7">
                <a href="<?= url('/events/pune-june-2026') ?>" class="btn btn-ghost">Back to event</a>
            </div>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
