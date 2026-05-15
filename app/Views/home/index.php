<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<!-- ========== HERO ========== -->
<section class="hero">
    <div class="hero-blob blob-1"></div>
    <div class="hero-blob blob-2"></div>

    <div class="container-eic relative z-10 py-16 sm:py-24 grid lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-7 fade-on-load">
            <div class="pill mb-5">
                <span class="w-1.5 h-1.5 rounded-full bg-current animate-pulse"></span>
                Established 2018 · Pan-India Network
            </div>

            <h1 class="font-display font-extrabold leading-[1.05] tracking-tight"
                style="font-size: clamp(2.25rem, 5.5vw, 4.5rem); color: var(--text);">
                Where India's
                <span class="text-gradient">Export-Import</span><br>
                community comes together.
            </h1>

            <p class="mt-6 max-w-xl text-lg leading-relaxed" style="color: var(--text-soft);">
                A nationwide club for shipping, freight, customs, logistics, and trade professionals.
                Network at our events, learn from peers, build partnerships that move cargo and careers forward.
            </p>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="<?= url('/register') ?>" class="btn btn-primary btn-lg">
                    Join the Club
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
                <a href="<?= url('/events') ?>" class="btn btn-ghost btn-lg">
                    <i data-lucide="calendar-days" class="w-4 h-4"></i>
                    Upcoming Events
                </a>
            </div>

            <div class="mt-10 flex flex-wrap items-center gap-6">
                <div class="flex -space-x-2">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <div class="w-9 h-9 rounded-full border-2 flex items-center justify-center text-xs font-bold"
                             style="background: linear-gradient(135deg, var(--brand-navy), var(--accent)); color: white; border-color: var(--bg);">
                            <?= chr(64 + $i) ?>
                        </div>
                    <?php endfor; ?>
                </div>
                <div class="text-sm" style="color: var(--text-soft);">
                    <strong style="color: var(--text);"><?= number_format($stats['members']) ?>+</strong> active members
                    across <strong style="color: var(--text);"><?= $stats['cities'] ?></strong> cities
                </div>
            </div>
        </div>

        <!-- Right column: photo collage from legacy block images -->
        <div class="lg:col-span-5 relative hidden lg:block">
            <?php
            // block_images load reliably; slider_image entries mostly 404 (pre-cleanup)
            $heroPhotos = array_slice(array_merge($blockImages, $sliderImages), 0, 3);
            $heroPhotos = array_pad($heroPhotos, 3, ['slider_image' => '', 'block_image' => '']);
            $photoSrc = function ($p) {
                $val = $p['block_image'] ?? $p['slider_image'] ?? '';
                return image_url($val, 'event');
            };
            ?>
            <div class="space-y-3">
                <!-- Wide hero photo with overlay banner -->
                <div class="relative rounded-3xl overflow-hidden aspect-[16/10]" data-aos="fade-left" data-aos-duration="800">
                    <img src="<?= e($photoSrc($heroPhotos[0])) ?>" alt="" class="w-full h-full object-cover" style="object-position: center 40%;">
                    <div class="absolute inset-0" style="background: linear-gradient(180deg, transparent 55%, rgba(11,31,58,.85)); pointer-events:none;"></div>
                    <div class="absolute bottom-5 left-5 right-5 text-white">
                        <span class="pill" style="background: rgba(255,255,255,.18); color: white; border-color: rgba(255,255,255,.3);">Live network</span>
                        <div class="font-display font-bold text-xl mt-2"><?= number_format($stats['members']) ?>+ members across India</div>
                    </div>
                </div>

                <!-- Two thumbnails side-by-side -->
                <div class="grid grid-cols-2 gap-3">
                    <div class="rounded-2xl overflow-hidden aspect-[4/3]" data-aos="fade-left" data-aos-delay="120" data-aos-duration="800">
                        <img src="<?= e($photoSrc($heroPhotos[1])) ?>" alt="" class="w-full h-full object-cover">
                    </div>
                    <div class="rounded-2xl overflow-hidden aspect-[4/3]" data-aos="fade-left" data-aos-delay="240" data-aos-duration="800">
                        <img src="<?= e($photoSrc($heroPhotos[2])) ?>" alt="" class="w-full h-full object-cover">
                    </div>
                </div>

                <!-- Inline meetups card BELOW the photos (no longer an overlay) -->
                <div class="card glass flex items-center gap-4 py-4" data-aos="fade-up" data-aos-delay="360">
                    <span class="card-icon !mb-0 !w-12 !h-12 flex-shrink-0"><i data-lucide="users-round" class="w-5 h-5"></i></span>
                    <div class="min-w-0">
                        <div class="font-display font-bold text-base">Real-world meetups</div>
                        <p class="text-sm" style="color: var(--text-soft);">Quarterly Get-Togethers across India.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== PROMOTIONS MARQUEE (right-to-left, slower) ========== -->
<?php if (!empty($sliderImages)): ?>
<section class="py-8" style="background: var(--surface);" data-aos="fade-up">
    <div class="text-center mb-5">
        <span class="pill"><i data-lucide="megaphone" class="w-3 h-3"></i> Promotions</span>
    </div>
    <div class="marquee">
        <div class="marquee-track marquee-slow">
            <?php
            $promoLoop = array_merge($sliderImages, $sliderImages); // duplicate for seamless loop
            foreach ($promoLoop as $pi):
                $src = image_url($pi['slider_image'] ?? '', 'event');
            ?>
                <div class="flex-shrink-0 w-72 sm:w-96 aspect-[16/9] rounded-2xl overflow-hidden" style="border: 1px solid var(--border); background: var(--surface-2);">
                    <img src="<?= e($src) ?>" alt="" loading="lazy" class="w-full h-full object-cover">
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ========== MOMENTS MARQUEE (left-to-right, faster) ========== -->
<?php if (!empty($blockImages)): ?>
<section class="py-8 border-y" style="border-color: var(--border); background: var(--bg-soft);" data-aos="fade-up">
    <div class="text-center mb-5">
        <span class="pill pill-amber"><i data-lucide="camera" class="w-3 h-3"></i> Moments from EIC events</span>
    </div>
    <div class="marquee">
        <div class="marquee-track marquee-ltr">
            <?php
            $momentsLoop = array_merge($blockImages, $blockImages); // duplicate for seamless loop
            foreach ($momentsLoop as $bi):
                $src = image_url($bi['block_image'] ?? '', 'event');
            ?>
                <div class="flex-shrink-0 w-64 sm:w-80 aspect-[4/3] rounded-2xl overflow-hidden" style="border: 1px solid var(--border);">
                    <img src="<?= e($src) ?>" alt="" loading="lazy" class="w-full h-full object-cover">
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ========== STATS BAR ========== -->
<section class="border-y" style="border-color: var(--border); background: var(--surface);">
    <div class="container-eic grid grid-cols-2 sm:grid-cols-4 gap-y-8 gap-x-4 py-10">
        <?php
        $items = [
            ['label' => 'Active Members', 'value' => $stats['members'], 'suffix' => '+'],
            ['label' => 'Cities Covered', 'value' => $stats['cities'], 'suffix' => ''],
            ['label' => 'Events Hosted',  'value' => $stats['events'], 'suffix' => '+'],
            ['label' => 'Years Strong',   'value' => $stats['years'],  'suffix' => '+'],
        ];
        foreach ($items as $i => $item): ?>
            <div class="text-center" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                <div class="stat-number" data-counter="<?= (int) $item['value'] ?>" data-suffix="<?= e($item['suffix']) ?>">0</div>
                <div class="text-xs sm:text-sm uppercase tracking-wider mt-2 font-semibold" style="color: var(--text-soft);"><?= e($item['label']) ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ========== WHAT WE DO ========== -->
<section class="section">
    <div class="container-eic">
        <div class="text-center max-w-2xl mx-auto" data-aos="fade-up">
            <span class="pill mb-4">What we do</span>
            <h2 class="font-display font-bold text-3xl sm:text-5xl leading-tight" style="color: var(--text);">
                Built for the people who <span class="text-gradient">move trade</span>.
            </h2>
            <p class="mt-4 text-base sm:text-lg" style="color: var(--text-soft);">
                Six pillars of activity that keep India's EXIM community connected, capable, and growing.
            </p>
        </div>

        <div class="bento mt-16">
            <?php
            $services = [
                ['icon' => 'calendar-check-2', 'title' => 'Events &amp; Get-Togethers', 'desc' => 'Quarterly regional meetups bringing together logistics, customs, freight and shipping professionals. Pune, Mumbai, Delhi, Chennai, Hyderabad, Ahmedabad and more.', 'class' => 'bento-wide'],
                ['icon' => 'briefcase',         'title' => 'Member Directory',         'desc' => 'Verified profiles. Search by city or work type.', 'class' => 'bento-mid'],
                ['icon' => 'graduation-cap',    'title' => 'Hazmat &amp; Training',     'desc' => 'Certification workshops led by industry experts.', 'class' => 'bento-mid'],
                ['icon' => 'newspaper',         'title' => 'Industry News &amp; Press', 'desc' => 'Curated updates and press releases on trade policy, port news, freight markets.', 'class' => 'bento-mid'],
                ['icon' => 'building-2',        'title' => 'Stall Bookings &amp; Exhibitions', 'desc' => 'Reserve a stall at our flagship exhibitions. Showcase your services to a focused industry audience.', 'class' => 'bento-wide'],
                ['icon' => 'heart-handshake',   'title' => 'Job Board &amp; Talent',    'desc' => 'Hire trained candidates from our talent pool, or list your profile.', 'class' => 'bento-half'],
                ['icon' => 'droplet',           'title' => 'Blood Donor Network',       'desc' => 'A members-led emergency blood-donor network across cities.', 'class' => 'bento-half'],
            ];
            foreach ($services as $i => $s): ?>
                <div class="<?= $s['class'] ?> card" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 80 ?>">
                    <div class="card-icon"><i data-lucide="<?= e($s['icon']) ?>" class="w-5 h-5"></i></div>
                    <h3 class="font-display font-bold text-xl mb-2"><?= $s['title'] ?></h3>
                    <p class="text-sm leading-relaxed" style="color: var(--text-soft);"><?= $s['desc'] ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ========== UPCOMING EVENTS ========== -->
<section class="section" style="background: var(--bg-soft);">
    <div class="container-eic">
        <div class="flex items-end justify-between mb-10 flex-wrap gap-4" data-aos="fade-up">
            <div>
                <span class="pill pill-amber mb-3">Upcoming</span>
                <h2 class="font-display font-bold text-3xl sm:text-4xl mt-2">Events &amp; meetups</h2>
            </div>
            <a href="<?= url('/events') ?>" class="btn btn-outline">View all <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
        </div>

        <?php if (!empty($events)): ?>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($events as $i => $ev): ?>
                <a href="<?= url('/events/' . $ev['event_id']) ?>" class="card group block" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                    <div class="aspect-[16/10] -mx-6 -mt-6 mb-5 overflow-hidden rounded-t-xl"
                         style="background: linear-gradient(135deg, var(--brand-navy), var(--brand-navy-700));">
                        <img src="<?= e(image_url($ev['event_image'] ?? '', 'event')) ?>" alt="<?= e($ev['event_name']) ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    </div>
                    <div class="flex items-center gap-2 text-xs uppercase tracking-wider font-semibold mb-3" style="color: var(--accent);">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                        <?= e($ev['event_port'] ?: 'India') ?>
                        <span style="color: var(--border-strong);">•</span>
                        <?= e(format_date($ev['date_of_event'] ?: $ev['event_date'])) ?>
                    </div>
                    <h3 class="font-display font-bold text-lg mb-2 group-hover:text-teal-600 transition-colors" style="color: var(--text);"><?= e($ev['event_name']) ?></h3>
                    <p class="text-sm" style="color: var(--text-soft);"><?= e(str_excerpt($ev['event_venue'] ?: $ev['event_address'], 100)) ?></p>
                </a>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
            <div class="card text-center py-14">
                <i data-lucide="calendar-x" class="w-12 h-12 mx-auto mb-4" style="color: var(--text-muted);"></i>
                <p style="color: var(--text-soft);">No active events right now — check back soon.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- ========== CITY PRESENCE ========== -->
<section class="section">
    <div class="container-eic">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div data-aos="fade-right">
                <span class="pill mb-3">Pan-India presence</span>
                <h2 class="font-display font-bold text-3xl sm:text-4xl mt-3 mb-5">From every major port and trade hub.</h2>
                <p class="text-base leading-relaxed mb-6" style="color: var(--text-soft);">
                    Our community spans India's busiest ports and inland container depots. Wherever you ship from, there's a member nearby.
                </p>
                <div class="flex flex-wrap gap-3">
                    <a href="<?= url('/register') ?>" class="btn btn-primary">Become a member</a>
                    <a href="<?= url('/about') ?>" class="btn btn-ghost">Why join us</a>
                </div>
            </div>

            <div data-aos="fade-left" data-aos-delay="100">
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <?php foreach (array_slice($cityCounts, 0, 12) as $i => $c):
                        $city = preg_replace('/^[A-Z]+-/', '', $c['city_port']);
                    ?>
                    <div class="surface px-4 py-3 flex items-center justify-between hover:border-current transition" style="border-color: var(--border);">
                        <span class="text-sm font-semibold truncate" style="color: var(--text);"><?= e(ucfirst(strtolower($city))) ?></span>
                        <span class="text-xs font-bold" style="color: var(--accent);"><?= number_format((int) $c['count']) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== TESTIMONIALS ========== -->
<?php if (!empty($testimonials)): ?>
<section class="section" style="background: var(--bg-soft);">
    <div class="container-eic">
        <div class="text-center max-w-2xl mx-auto mb-12" data-aos="fade-up">
            <span class="pill pill-amber mb-3">Voices</span>
            <h2 class="font-display font-bold text-3xl sm:text-4xl mt-2">What members say</h2>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <?php foreach ($testimonials as $i => $t): ?>
                <div class="card relative" data-aos="fade-up" data-aos-delay="<?= ($i % 4) * 100 ?>">
                    <i data-lucide="quote" class="w-8 h-8 opacity-20 absolute top-5 right-5" style="color: var(--accent);"></i>
                    <p class="text-base leading-relaxed mb-6" style="color: var(--text);">
                        "<?= e(str_excerpt($t['description'], 280)) ?>"
                    </p>
                    <div class="flex items-center gap-3 pt-4 border-t" style="border-color: var(--border);">
                        <div class="w-11 h-11 rounded-full flex items-center justify-center font-bold text-sm"
                             style="background: linear-gradient(135deg, var(--accent), var(--highlight)); color: white;">
                            <?= initials($t['from_person'] ?: 'EIC') ?>
                        </div>
                        <div>
                            <div class="font-semibold text-sm" style="color: var(--text);"><?= e($t['from_person'] ?: 'EIC Member') ?></div>
                            <?php if (!empty($t['to_person'])): ?>
                                <div class="text-xs" style="color: var(--text-muted);">→ <?= e(str_excerpt($t['to_person'], 80)) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ========== LATEST NEWS ========== -->
<?php if (!empty($news)): ?>
<section class="section">
    <div class="container-eic">
        <div class="flex items-end justify-between mb-10 flex-wrap gap-4" data-aos="fade-up">
            <div>
                <span class="pill mb-3">Latest News</span>
                <h2 class="font-display font-bold text-3xl sm:text-4xl mt-2">Trade insights, port news &amp; announcements</h2>
            </div>
            <a href="<?= url('/news') ?>" class="btn btn-outline">All news <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <?php foreach ($news as $i => $n): ?>
                <a href="<?= url('/news/' . $n['news_id']) ?>" class="card group block" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                    <div class="aspect-video -mx-6 -mt-6 mb-5 overflow-hidden rounded-t-xl"
                         style="background: linear-gradient(135deg, var(--brand-navy), var(--brand-teal));">
                        <img src="<?= e(image_url($n['cover_image'] ?? '', 'news')) ?>" alt="" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    </div>
                    <div class="text-xs font-semibold uppercase tracking-wider mb-2" style="color: var(--accent);"><?= e(format_date($n['date'])) ?></div>
                    <h3 class="font-display font-bold text-lg leading-snug mb-2" style="color: var(--text);"><?= e(str_excerpt($n['title'], 80)) ?></h3>
                    <p class="text-sm" style="color: var(--text-soft);"><?= e(str_excerpt($n['description'], 110)) ?></p>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ========== CTA BAND ========== -->
<section class="section">
    <div class="container-eic">
        <div class="relative overflow-hidden rounded-3xl p-10 sm:p-16 text-center"
             style="background: linear-gradient(135deg, var(--brand-navy), var(--brand-navy-700));"
             data-aos="zoom-in">
            <div class="absolute -top-32 -right-32 w-96 h-96 rounded-full" style="background: radial-gradient(circle, var(--brand-teal), transparent 60%); opacity:.3;"></div>
            <div class="absolute -bottom-32 -left-32 w-96 h-96 rounded-full" style="background: radial-gradient(circle, var(--brand-amber), transparent 60%); opacity:.25;"></div>

            <div class="relative z-10 max-w-2xl mx-auto" style="color: white;">
                <span class="pill" style="background: rgba(255,255,255,.15); color: white; border-color: rgba(255,255,255,.25);">Membership is open</span>
                <h2 class="font-display font-bold text-3xl sm:text-5xl mt-5 leading-tight" style="color: white;">
                    Ready to network with India's <span class="text-gradient">EXIM community</span>?
                </h2>
                <p class="mt-5 text-base sm:text-lg" style="color: rgba(255,255,255,.85);">
                    Free to join. Get early invites to events, the member directory, and our newsletter.
                </p>
                <div class="mt-8 flex flex-wrap gap-3 justify-center">
                    <a href="<?= url('/register') ?>" class="btn btn-accent btn-lg">
                        Become a member
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                    <a href="<?= url('/contact') ?>" class="btn btn-lg" style="background: rgba(255,255,255,.1); color: white; border: 1px solid rgba(255,255,255,.25);">
                        Talk to us
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
