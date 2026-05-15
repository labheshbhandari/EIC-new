<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<!-- HERO -->
<section class="section pt-20" style="background: var(--gradient-hero); position: relative; overflow: hidden;">
    <div class="hero-blob blob-1"></div>
    <div class="hero-blob blob-2"></div>

    <div class="container-eic relative z-10 grid lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-7" data-aos="fade-up">
            <span class="pill pill-amber mb-4">
                <i data-lucide="calendar-check" class="w-3 h-3"></i>
                Upcoming · <?= e($event['date_display']) ?>
            </span>
            <h1 class="font-display font-extrabold leading-[1.05]" style="font-size: clamp(2.25rem, 5.5vw, 4.5rem); color: var(--text);">
                <?= e($event['name']) ?>
            </h1>
            <p class="mt-5 text-lg max-w-2xl" style="color: var(--text-soft);">
                A one-day flagship gathering — <strong style="color:var(--text);">Exhibition cum Training</strong> from <?= e($event['exhibition_time']) ?>, followed by a <strong style="color:var(--text);">Networking Dinner</strong> in the evening. Hundreds of EXIM professionals from across India in one room.
            </p>

            <div class="mt-6 flex items-start gap-3">
                <i data-lucide="map-pin" class="w-5 h-5 flex-shrink-0 mt-0.5" style="color: var(--accent);"></i>
                <p style="color: var(--text-soft);"><?= e($event['venue']) ?>
                    <?php if (!empty($event['maps'])): ?>
                        · <a href="<?= e($event['maps']) ?>" target="_blank" rel="noopener" style="color: var(--accent); font-weight: 600;">View on map →</a>
                    <?php endif; ?>
                </p>
            </div>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="<?= url('/events/pune-june-2026/exhibition-registration') ?>" class="btn btn-primary btn-lg">
                    <i data-lucide="ticket" class="w-4 h-4"></i> Exhibition Registration
                </a>
                <a href="<?= url('/events/pune-june-2026/dinner-registration') ?>" class="btn btn-accent btn-lg">
                    <i data-lucide="utensils" class="w-4 h-4"></i> Dinner Registration
                </a>
                <a href="<?= url('/events/pune-june-2026/stall-booking') ?>" class="btn btn-ghost btn-lg">
                    <i data-lucide="building-2" class="w-4 h-4"></i> Book a Stall
                </a>
            </div>
        </div>

        <div class="lg:col-span-5 space-y-3" data-aos="fade-left" data-aos-delay="100">
            <div class="card glass">
                <div class="card-icon"><i data-lucide="ticket" class="w-5 h-5"></i></div>
                <div class="font-display font-bold text-lg">Exhibition cum Training</div>
                <p class="text-sm mb-3" style="color: var(--text-soft);">Free entry · 11 industries on display · Real-time training sessions.</p>
                <div class="text-xs flex items-center gap-2" style="color: var(--text-muted);">
                    <i data-lucide="clock" class="w-3.5 h-3.5"></i> <?= e($event['exhibition_time']) ?>
                </div>
            </div>

            <div class="card glass">
                <div class="card-icon" style="color: var(--highlight);"><i data-lucide="utensils" class="w-5 h-5"></i></div>
                <div class="font-display font-bold text-lg">Networking Dinner</div>
                <p class="text-sm mb-3" style="color: var(--text-soft);">
                    EIC Members ₹<?= number_format($event['dinner_member']) ?> · Others ₹<?= number_format($event['dinner_nonmember']) ?>
                </p>
                <div class="text-xs flex items-center gap-2" style="color: var(--text-muted);">
                    <i data-lucide="clock" class="w-3.5 h-3.5"></i> <?= e($event['dinner_time']) ?>
                </div>
            </div>

            <div class="card glass">
                <div class="card-icon"><i data-lucide="building-2" class="w-5 h-5"></i></div>
                <div class="font-display font-bold text-lg">Stall Booking</div>
                <p class="text-sm" style="color: var(--text-soft);">Reserve a stall to showcase your services to a focused industry audience.</p>
            </div>
        </div>
    </div>
</section>

<!-- WHY ATTEND -->
<section class="section">
    <div class="container-eic">
        <div class="text-center max-w-2xl mx-auto mb-12" data-aos="fade-up">
            <span class="pill mb-3">Why attend</span>
            <h2 class="font-display font-bold text-3xl sm:text-4xl">An unmissable day for trade professionals</h2>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <?php foreach ([
                ['users', 'Network with peers', 'Hundreds of EXIM professionals, decision makers, and partners under one roof.'],
                ['lightbulb', 'Learn from experts', 'Live training sessions on logistics, customs, freight, and more.'],
                ['handshake', 'Strike deals', 'Targeted exhibition floor — 11 industries, vetted exhibitors.'],
                ['utensils', 'Cap the day off', 'Networking dinner with the EIC community.'],
            ] as $i => [$icon, $t, $d]): ?>
                <div class="card" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
                    <div class="card-icon"><i data-lucide="<?= e($icon) ?>" class="w-5 h-5"></i></div>
                    <div class="font-display font-bold mb-1.5"><?= e($t) ?></div>
                    <p class="text-sm" style="color: var(--text-soft);"><?= e($d) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- LIVE COUNTERS -->
<section class="py-16" style="background: var(--bg-soft);">
    <div class="container-eic grid sm:grid-cols-3 gap-6 text-center" data-aos="fade-up">
        <div>
            <div class="stat-number" data-counter="<?= (int) $counts['exhibition'] ?>">0</div>
            <div class="text-sm uppercase tracking-wider mt-2" style="color: var(--text-soft);">Exhibition registrations</div>
        </div>
        <div>
            <div class="stat-number" data-counter="<?= (int) $counts['dinner'] ?>">0</div>
            <div class="text-sm uppercase tracking-wider mt-2" style="color: var(--text-soft);">Dinner seats booked</div>
        </div>
        <div>
            <div class="stat-number" data-counter="<?= (int) $counts['stall'] ?>">0</div>
            <div class="text-sm uppercase tracking-wider mt-2" style="color: var(--text-soft);">Stall enquiries</div>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
