<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-12">
    <div class="container-eic grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-3"><?php require __DIR__ . '/_sidebar.php'; ?></div>

        <div class="lg:col-span-9 space-y-6">
            <div data-aos="fade-up">
                <span class="pill mb-2">Welcome back</span>
                <h1 class="font-display font-extrabold text-3xl sm:text-4xl mt-2">
                    Hi, <?= e($member['f_name'] ?: 'Member') ?> 👋
                </h1>
                <p class="mt-2" style="color: var(--text-soft);">Member ID: <strong style="color: var(--text);"><?= e($member['eximid']) ?></strong></p>
            </div>

            <!-- Quick stats -->
            <div class="grid sm:grid-cols-3 gap-4">
                <div class="card" data-aos="fade-up" data-aos-delay="100">
                    <div class="card-icon"><i data-lucide="calendar-check" class="w-5 h-5"></i></div>
                    <div class="text-3xl font-display font-extrabold"><?= number_format($eventCount) ?></div>
                    <div class="text-sm" style="color: var(--text-soft);">Events attended</div>
                </div>
                <div class="card" data-aos="fade-up" data-aos-delay="180">
                    <div class="card-icon" style="color: var(--highlight);"><i data-lucide="building" class="w-5 h-5"></i></div>
                    <div class="text-lg font-display font-semibold truncate"><?= e($member['c_name']) ?></div>
                    <div class="text-sm" style="color: var(--text-soft);">Company</div>
                </div>
                <div class="card" data-aos="fade-up" data-aos-delay="260">
                    <div class="card-icon"><i data-lucide="map-pin" class="w-5 h-5"></i></div>
                    <div class="text-lg font-display font-semibold truncate"><?= e($member['city_port']) ?></div>
                    <div class="text-sm" style="color: var(--text-soft);">City</div>
                </div>
            </div>

            <!-- Profile snapshot -->
            <div class="card" data-aos="fade-up" data-aos-delay="100">
                <div class="flex items-start justify-between gap-4 mb-5">
                    <h2 class="font-display font-bold text-xl">Your profile</h2>
                    <a href="<?= url('/member/profile') ?>" class="btn btn-ghost btn-sm">Edit <i data-lucide="pencil" class="w-3.5 h-3.5"></i></a>
                </div>
                <div class="grid sm:grid-cols-2 gap-4 text-sm">
                    <?php
                    $rows = [
                        'Email'     => $member['p_email'],
                        'Mobile'    => $member['pmobile'],
                        'Work type' => $member['work_type'],
                        'Address'   => str_excerpt($member['address'], 60),
                    ];
                    foreach ($rows as $k => $v): ?>
                        <div>
                            <div class="text-xs uppercase tracking-wider font-semibold" style="color: var(--text-muted);"><?= e($k) ?></div>
                            <div class="mt-1" style="color: var(--text);"><?= e($v ?: '—') ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Upcoming events -->
            <?php if (!empty($upcomingEvents)): ?>
            <div class="card" data-aos="fade-up" data-aos-delay="120">
                <div class="flex items-end justify-between mb-5">
                    <h2 class="font-display font-bold text-xl">Upcoming events</h2>
                    <a href="<?= url('/events') ?>" class="text-sm font-semibold" style="color: var(--accent);">View all →</a>
                </div>
                <div class="space-y-3">
                    <?php foreach ($upcomingEvents as $ev): ?>
                        <a href="<?= url('/events/' . $ev['event_id']) ?>" class="surface-2 p-4 flex items-center gap-4 hover:border-accent transition" style="border-color: var(--border);">
                            <div class="card-icon !mb-0 !w-12 !h-12 flex-shrink-0"><i data-lucide="calendar" class="w-5 h-5"></i></div>
                            <div class="flex-1 min-w-0">
                                <div class="font-semibold truncate" style="color: var(--text);"><?= e($ev['event_name']) ?></div>
                                <div class="text-xs" style="color: var(--text-muted);">
                                    <?= e($ev['event_port']) ?> · <?= e(format_date($ev['date_of_event'] ?: $ev['event_date'])) ?>
                                </div>
                            </div>
                            <i data-lucide="arrow-right" class="w-4 h-4" style="color: var(--accent);"></i>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
