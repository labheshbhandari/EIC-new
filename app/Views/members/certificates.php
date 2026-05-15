<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-12">
    <div class="container-eic grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-3"><?php require __DIR__ . '/_sidebar.php'; ?></div>

        <div class="lg:col-span-9" data-aos="fade-up">
            <h1 class="font-display font-extrabold text-3xl mb-6">My Certificates</h1>

            <?php if (empty($certs)): ?>
                <div class="card text-center py-12">
                    <i data-lucide="award" class="w-12 h-12 mx-auto mb-4" style="color: var(--text-muted);"></i>
                    <h3 class="font-display font-bold text-lg mb-2">No certificates yet</h3>
                    <p style="color: var(--text-soft);">Certificates will appear here after you attend qualifying events.</p>
                </div>
            <?php else: ?>
                <div class="grid sm:grid-cols-2 gap-4">
                    <?php foreach ($certs as $c): ?>
                        <div class="card">
                            <div class="card-icon"><i data-lucide="award" class="w-5 h-5"></i></div>
                            <div class="font-display font-bold text-lg mb-2"><?= e($c['event_name'] ?: 'Event #' . $c['event_id']) ?></div>
                            <?php if (!empty($c['pdf'])): ?>
                                <a href="<?= e(image_url($c['pdf'])) ?>" target="_blank" class="btn btn-accent btn-sm w-full">
                                    Download PDF <i data-lucide="download" class="w-4 h-4"></i>
                                </a>
                            <?php endif; ?>
                            <?php if (!empty($c['qr_image'])): ?>
                                <a href="<?= e(image_url($c['qr_image'])) ?>" target="_blank" class="btn btn-ghost btn-sm w-full mt-2">
                                    View QR pass <i data-lucide="qr-code" class="w-4 h-4"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
