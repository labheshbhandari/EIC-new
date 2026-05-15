<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<?php $puneEvent = \App\Controllers\JuneEventController::eventConfig(); ?>

<section class="section pt-20" style="background: var(--gradient-hero); position: relative; overflow: hidden;">
    <div class="hero-blob blob-1"></div>
    <div class="container-eic relative z-10">
        <div class="max-w-3xl" data-aos="fade-up">
            <span class="pill pill-amber mb-4">Events &amp; meetups</span>
            <h1 class="font-display font-extrabold leading-tight" style="font-size: clamp(2.25rem, 5vw, 4rem); color: var(--text);">
                Where India's <span class="text-gradient">EXIM community</span> meets.
            </h1>
            <p class="mt-6 text-lg" style="color: var(--text-soft);">
                Quarterly Get-Togethers, exhibitions, training workshops, and networking dinners — across every major Indian trade hub.
            </p>
        </div>
    </div>
</section>

<!-- ============= UPCOMING EVENTS ============= -->
<section class="section">
    <div class="container-eic">
        <div class="flex items-end justify-between flex-wrap gap-3 mb-10" data-aos="fade-up">
            <div>
                <span class="pill pill-amber"><i data-lucide="calendar-clock" class="w-3 h-3"></i> Coming up</span>
                <h2 class="font-display font-bold text-3xl sm:text-4xl mt-3">Upcoming Events</h2>
            </div>
        </div>

        <!-- Featured: Pune June 2026 -->
        <a href="<?= url('/events/pune-june-2026') ?>" class="card group block relative overflow-hidden" data-aos="fade-up"
           style="background: linear-gradient(135deg, var(--brand-navy), var(--brand-navy-700)); color: white; border: none;">
            <div class="absolute -top-32 -right-32 w-96 h-96 rounded-full"
                 style="background: radial-gradient(circle, var(--brand-teal), transparent 60%); opacity:.35;"></div>
            <div class="absolute -bottom-40 -left-32 w-96 h-96 rounded-full"
                 style="background: radial-gradient(circle, var(--brand-amber), transparent 60%); opacity:.25;"></div>

            <div class="relative z-10 grid lg:grid-cols-12 gap-8 p-2 sm:p-4 lg:p-6">
                <div class="lg:col-span-7">
                    <div class="flex flex-wrap items-center gap-2 mb-4">
                        <span class="pill" style="background: rgba(255,255,255,.18); color: white; border-color: rgba(255,255,255,.3);">
                            <span class="w-1.5 h-1.5 rounded-full bg-current animate-pulse"></span>
                            Live · Registrations Open
                        </span>
                        <span class="pill" style="background: rgba(0,200,168,.25); color: white; border-color: rgba(0,200,168,.4);">
                            <i data-lucide="calendar" class="w-3 h-3"></i> <?= e($puneEvent['date_display']) ?>
                        </span>
                    </div>
                    <h3 class="font-display font-extrabold leading-tight" style="font-size: clamp(1.75rem, 4vw, 2.75rem);">
                        <?= e($puneEvent['name']) ?>
                    </h3>
                    <p class="mt-3 text-base" style="color: rgba(255,255,255,.85);">
                        Exhibition cum Training (10:00 AM – 5:00 PM) followed by a Networking Dinner. Three flows: free exhibition pass, paid dinner seat, or stall booking for exhibitors.
                    </p>
                    <p class="mt-3 text-sm flex items-center gap-2" style="color: rgba(255,255,255,.75);">
                        <i data-lucide="map-pin" class="w-4 h-4"></i> Mahalaxmi Lawns, Karve Nagar, Pune
                    </p>

                    <div class="mt-6 flex flex-wrap gap-2">
                        <span class="btn btn-accent btn-sm pointer-events-none">
                            <i data-lucide="ticket" class="w-3.5 h-3.5"></i> Exhibition Reg
                        </span>
                        <span class="btn btn-sm pointer-events-none" style="background: rgba(245,166,35,.85); color: #1F1206;">
                            <i data-lucide="utensils" class="w-3.5 h-3.5"></i> Dinner Reg
                        </span>
                        <span class="btn btn-sm pointer-events-none" style="background: rgba(255,255,255,.18); color: white; border: 1px solid rgba(255,255,255,.3);">
                            <i data-lucide="building-2" class="w-3.5 h-3.5"></i> Stall Booking
                        </span>
                    </div>
                </div>

                <div class="lg:col-span-5 flex items-center justify-center">
                    <div class="w-full surface text-center p-8 rounded-2xl" style="background: rgba(255,255,255,.08); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,.18);">
                        <?php
                        $eventDt = new DateTime($puneEvent['date']);
                        $now = new DateTime();
                        $diff = $now->diff($eventDt);
                        $days = $now > $eventDt ? 0 : (int) $diff->days;
                        ?>
                        <div class="text-xs uppercase tracking-[0.2em] font-bold" style="color: rgba(255,255,255,.6);">Countdown</div>
                        <div class="font-display font-extrabold mt-3" style="font-size: clamp(3rem, 6vw, 4.5rem); line-height: 1; background: linear-gradient(135deg, #00C8A8, #F5A623); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent;">
                            <?= $days ?>
                        </div>
                        <div class="text-sm mt-2" style="color: rgba(255,255,255,.85);">days to go</div>
                        <div class="mt-6 text-sm font-semibold" style="color: white;">
                            View details &amp; register <i data-lucide="arrow-right" class="w-4 h-4 inline ml-0.5 group-hover:translate-x-1 transition"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
</section>

<!-- ============= PAST EVENTS ============= -->
<section class="section" style="background: var(--bg-soft);">
    <div class="container-eic">
        <div class="flex items-end justify-between flex-wrap gap-3 mb-10" data-aos="fade-up">
            <div>
                <span class="pill"><i data-lucide="archive" class="w-3 h-3"></i> Archive</span>
                <h2 class="font-display font-bold text-3xl sm:text-4xl mt-3">Past Events</h2>
                <p class="mt-1" style="color: var(--text-soft);"><?= number_format(count($events)) ?> events on record</p>
            </div>
        </div>

        <?php if (empty($events)): ?>
            <div class="card text-center py-16">
                <i data-lucide="calendar-x" class="w-12 h-12 mx-auto mb-4" style="color: var(--text-muted);"></i>
                <h3 class="font-display font-bold text-xl mb-2">No past events</h3>
            </div>
        <?php else: ?>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($events as $i => $ev): ?>
                <a href="<?= url('/events/' . $ev['event_id']) ?>" class="card group block" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 100 ?>">
                    <div class="aspect-[16/10] -mx-6 -mt-6 mb-5 overflow-hidden rounded-t-xl">
                        <img src="<?= e(image_url($ev['event_image'] ?? '', 'event')) ?>" alt="<?= e($ev['event_name']) ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    </div>

                    <div class="flex items-center gap-2 text-xs uppercase tracking-wider font-semibold mb-3" style="color: var(--accent);">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                        <?= e($ev['event_port'] ?: 'India') ?>
                        <span style="color: var(--border-strong);">•</span>
                        <?= e(format_date($ev['date_of_event'] ?: $ev['event_date'])) ?>
                    </div>
                    <h3 class="font-display font-bold text-lg mb-2"><?= e($ev['event_name']) ?></h3>
                    <p class="text-sm mb-3" style="color: var(--text-soft);"><?= e(str_excerpt($ev['event_venue'] ?: $ev['event_address'], 110)) ?></p>
                    <div class="flex items-center gap-2 text-sm font-semibold" style="color: var(--accent);">
                        Recap <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition"></i>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
