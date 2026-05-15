<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-12">
    <div class="container-eic grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-3"><?php require __DIR__ . '/_sidebar.php'; ?></div>

        <div class="lg:col-span-9" data-aos="fade-up">
            <h1 class="font-display font-extrabold text-3xl mb-6">My Registrations</h1>

            <?php if (empty($regs)): ?>
                <div class="card text-center py-12">
                    <i data-lucide="ticket-x" class="w-12 h-12 mx-auto mb-4" style="color: var(--text-muted);"></i>
                    <h3 class="font-display font-bold text-lg mb-2">No registrations yet</h3>
                    <p class="mb-5" style="color: var(--text-soft);">You haven't registered for any events yet.</p>
                    <a href="<?= url('/events') ?>" class="btn btn-primary">Browse events</a>
                </div>
            <?php else: ?>
                <div class="space-y-3">
                    <?php foreach ($regs as $r): ?>
                        <div class="card flex flex-col sm:flex-row sm:items-center gap-4">
                            <div class="card-icon !mb-0 !w-12 !h-12 flex-shrink-0"><i data-lucide="ticket" class="w-5 h-5"></i></div>
                            <div class="flex-1 min-w-0">
                                <div class="font-display font-bold text-lg"><?= e($r['event_name'] ?: 'Event #' . $r['event_id']) ?></div>
                                <div class="text-sm" style="color: var(--text-soft);">
                                    <?= e($r['event_port']) ?> · <?= e(format_date($r['date_of_event'])) ?>
                                </div>
                                <?php if (!empty($r['transactionid'])): ?>
                                    <div class="text-xs mt-1" style="color: var(--text-muted);">Txn: <?= e($r['transactionid']) ?></div>
                                <?php endif; ?>
                            </div>
                            <span class="pill <?= ((int)$r['status'] === 1 || $r['status'] === '1') ? '' : 'pill-amber' ?>">
                                <?= ((int)$r['status'] === 1 || $r['status'] === '1') ? 'Confirmed' : 'Pending' ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
