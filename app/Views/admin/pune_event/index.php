<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-12">
    <div class="container-eic grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-3"><?php require __DIR__ . '/../partials/sidebar.php'; ?></div>

        <div class="lg:col-span-9 space-y-6">
            <div data-aos="fade-up">
                <span class="pill pill-amber">Upcoming · <?= e(env('PUNE_EVENT_DATE_DISPLAY', '2nd June 2026')) ?></span>
                <h1 class="font-display font-extrabold text-3xl mt-2">Pune Event – June 2026</h1>
                <p style="color: var(--text-soft);">Registrations, bookings and attendance for the Pune flagship event.</p>
            </div>

            <!-- Top stat tiles -->
            <div class="grid sm:grid-cols-3 gap-4">
                <?php
                $tiles = [
                    ['icon' => 'ticket', 'label' => 'Exhibition Regs', 'value' => $stats['exhibition'], 'href' => '/admin/pune-event/exhibition-registrations'],
                    ['icon' => 'utensils', 'label' => 'Dinner Regs', 'value' => $stats['dinner'], 'href' => '/admin/pune-event/dinner-registrations'],
                    ['icon' => 'building-2', 'label' => 'Stall Bookings', 'value' => $stats['stall'], 'href' => '/admin/pune-event/stall-bookings'],
                ];
                foreach ($tiles as $i => $t): ?>
                    <a href="<?= url($t['href']) ?>" class="card group block" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
                        <div class="flex items-start justify-between">
                            <span class="card-icon !mb-2 !w-10 !h-10"><i data-lucide="<?= e($t['icon']) ?>" class="w-4 h-4"></i></span>
                            <i data-lucide="arrow-up-right" class="w-4 h-4 opacity-50 group-hover:opacity-100" style="color: var(--accent);"></i>
                        </div>
                        <div class="text-2xl font-display font-extrabold mt-1"><?= number_format((int) $t['value']) ?></div>
                        <div class="text-xs uppercase tracking-wider font-semibold" style="color: var(--text-muted);"><?= e($t['label']) ?></div>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Attendance row -->
            <div class="grid sm:grid-cols-3 gap-4">
                <a href="<?= url('/admin/pune-event/exhibition-attendance') ?>" class="card group block" data-aos="fade-up" data-aos-delay="0">
                    <div class="flex items-start justify-between">
                        <span class="card-icon !mb-2 !w-10 !h-10" style="color: var(--highlight);"><i data-lucide="check-square" class="w-4 h-4"></i></span>
                        <i data-lucide="arrow-up-right" class="w-4 h-4 opacity-50 group-hover:opacity-100" style="color: var(--accent);"></i>
                    </div>
                    <div class="text-2xl font-display font-extrabold mt-1"><?= number_format($stats['exhibition_attended']) ?> / <?= number_format($stats['exhibition']) ?></div>
                    <div class="text-xs uppercase tracking-wider font-semibold" style="color: var(--text-muted);">Exhibition Attendance</div>
                </a>
                <a href="<?= url('/admin/pune-event/dinner-attendance') ?>" class="card group block" data-aos="fade-up" data-aos-delay="80">
                    <div class="flex items-start justify-between">
                        <span class="card-icon !mb-2 !w-10 !h-10" style="color: var(--highlight);"><i data-lucide="check-square" class="w-4 h-4"></i></span>
                        <i data-lucide="arrow-up-right" class="w-4 h-4 opacity-50 group-hover:opacity-100" style="color: var(--accent);"></i>
                    </div>
                    <div class="text-2xl font-display font-extrabold mt-1"><?= number_format($stats['dinner_attended']) ?> / <?= number_format($stats['dinner']) ?></div>
                    <div class="text-xs uppercase tracking-wider font-semibold" style="color: var(--text-muted);">Dinner Attendance</div>
                </a>
                <div class="card" data-aos="fade-up" data-aos-delay="160">
                    <span class="card-icon !mb-2 !w-10 !h-10"><i data-lucide="indian-rupee" class="w-4 h-4"></i></span>
                    <div class="text-2xl font-display font-extrabold mt-1">₹<?= number_format($stats['dinner_revenue']) ?></div>
                    <div class="text-xs uppercase tracking-wider font-semibold" style="color: var(--text-muted);">Dinner Revenue</div>
                </div>
            </div>

            <!-- Quick links list -->
            <div class="card" data-aos="fade-up">
                <h2 class="font-display font-bold text-xl mb-4">Manage</h2>
                <div class="space-y-2">
                    <?php $items = [
                        ['ticket', 'Exhibition Registrations', '/admin/pune-event/exhibition-registrations'],
                        ['utensils', 'Networking Dinner Registrations', '/admin/pune-event/dinner-registrations'],
                        ['building-2', 'Stall Bookings', '/admin/pune-event/stall-bookings'],
                        ['check-square', 'Exhibition Attendance', '/admin/pune-event/exhibition-attendance'],
                        ['check-square', 'Dinner Attendance', '/admin/pune-event/dinner-attendance'],
                    ]; foreach ($items as [$ic, $lbl, $href]): ?>
                        <a href="<?= url($href) ?>" class="surface-2 p-3 flex items-center gap-3 hover:border-current transition" style="border-color: var(--border);">
                            <span class="card-icon !mb-0 !w-10 !h-10 flex-shrink-0"><i data-lucide="<?= e($ic) ?>" class="w-4 h-4"></i></span>
                            <span class="font-semibold flex-1" style="color: var(--text);"><?= e($lbl) ?></span>
                            <i data-lucide="chevron-right" class="w-4 h-4" style="color: var(--text-muted);"></i>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
