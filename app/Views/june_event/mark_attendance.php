<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-20" style="min-height: 70vh; display: flex; align-items: center;">
    <div class="container-eic max-w-md">
        <div class="card text-center py-10" data-aos="fade-up">
            <?php if ($status === 'success'): ?>
                <div class="w-20 h-20 mx-auto mb-5 rounded-full flex items-center justify-center"
                     style="background: linear-gradient(135deg, var(--accent), var(--highlight)); color: white;">
                    <i data-lucide="check" class="w-10 h-10"></i>
                </div>
                <h1 class="font-display font-extrabold text-3xl mb-2">Attendance Marked</h1>
                <p class="mb-4" style="color: var(--text-soft);"><?= e($message) ?></p>
                <div class="surface-2 p-4 text-left mt-4">
                    <div class="text-xs uppercase tracking-wider font-semibold mb-1" style="color: var(--text-muted);">Attendee</div>
                    <div class="font-semibold mb-2" style="color: var(--text);"><?= e($name ?? '') ?></div>
                    <div class="text-xs uppercase tracking-wider font-semibold mb-1" style="color: var(--text-muted);">Reg ID</div>
                    <div class="font-mono font-bold" style="color: var(--accent);"><?= e($reg_no ?? '') ?></div>
                    <div class="text-xs uppercase tracking-wider font-semibold mt-2 mb-1" style="color: var(--text-muted);">Event</div>
                    <div style="color: var(--text);"><?= e($event_type ?? '') ?></div>
                </div>
            <?php elseif ($status === 'already'): ?>
                <div class="w-20 h-20 mx-auto mb-5 rounded-full flex items-center justify-center"
                     style="background: var(--highlight); color: white;">
                    <i data-lucide="info" class="w-10 h-10"></i>
                </div>
                <h1 class="font-display font-extrabold text-2xl mb-2">Already Marked</h1>
                <p class="mb-4" style="color: var(--text-soft);">This attendee is already checked in.</p>
                <div class="surface-2 p-4 text-left mt-4">
                    <div class="font-semibold" style="color: var(--text);"><?= e($name ?? '') ?></div>
                    <div class="font-mono text-sm mt-1" style="color: var(--accent);"><?= e($reg_no ?? '') ?></div>
                    <div class="text-xs mt-1" style="color: var(--text-muted);"><?= e($event_type ?? '') ?></div>
                </div>
            <?php else: ?>
                <div class="w-20 h-20 mx-auto mb-5 rounded-full flex items-center justify-center"
                     style="background: #E04F5F; color: white;">
                    <i data-lucide="x" class="w-10 h-10"></i>
                </div>
                <h1 class="font-display font-extrabold text-2xl mb-2">Invalid QR</h1>
                <p style="color: var(--text-soft);"><?= e($message) ?></p>
            <?php endif; ?>

            <div class="mt-6">
                <a href="<?= url('/events/pune-june-2026') ?>" class="btn btn-ghost btn-sm">Back to event</a>
            </div>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
