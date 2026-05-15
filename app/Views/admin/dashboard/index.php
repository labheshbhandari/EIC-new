<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-12">
    <div class="container-eic grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-3"><?php require __DIR__ . '/../partials/sidebar.php'; ?></div>

        <div class="lg:col-span-9 space-y-6">
            <div class="flex items-end justify-between flex-wrap gap-4" data-aos="fade-up">
                <div>
                    <span class="pill mb-2">Admin</span>
                    <h1 class="font-display font-extrabold text-3xl sm:text-4xl mt-2">Dashboard</h1>
                    <p style="color: var(--text-soft);">Quick view of activity across the platform.</p>
                </div>
                <div class="text-xs" style="color: var(--text-muted);">Last updated: <?= date('d M Y · H:i') ?></div>
            </div>

            <!-- Stat tiles -->
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <?php
                $tiles = [
                    ['icon' => 'users',          'label' => 'Active members', 'value' => $stats['members'],       'href' => '/admin/members?status=1'],
                    ['icon' => 'user-plus',      'label' => 'Pending approval','value' => $stats['pending'],       'href' => '/admin/members?status=0'],
                    ['icon' => 'mail',           'label' => 'Enquiries',      'value' => $stats['enquiries'],     'href' => '/admin/contact-enquiries'],
                    ['icon' => 'building-2',     'label' => 'Stall bookings', 'value' => $stats['stallBookings'], 'href' => '/admin/stall-bookings'],
                    ['icon' => 'newspaper',      'label' => 'News articles',  'value' => $stats['newsCount'],     'href' => '/admin/news'],
                    ['icon' => 'images',         'label' => 'Galleries',      'value' => $stats['galleries'],     'href' => '/admin/gallery'],
                    ['icon' => 'megaphone',      'label' => 'Subscribers',    'value' => $stats['subscribers'],   'href' => '#'],
                    ['icon' => 'droplet',        'label' => 'Blood donors',   'value' => $stats['donors'],        'href' => '#'],
                ];
                foreach ($tiles as $i => $t): ?>
                    <a href="<?= url($t['href']) ?>" class="card group block" data-aos="fade-up" data-aos-delay="<?= ($i % 4) * 60 ?>">
                        <div class="flex items-start justify-between">
                            <span class="card-icon !mb-2 !w-10 !h-10"><i data-lucide="<?= e($t['icon']) ?>" class="w-4 h-4"></i></span>
                            <i data-lucide="arrow-up-right" class="w-4 h-4 opacity-50 group-hover:opacity-100 group-hover:translate-x-0.5 -translate-y-0.5 transition" style="color: var(--accent);"></i>
                        </div>
                        <div class="text-2xl font-display font-extrabold mt-1" style="color: var(--text);"><?= number_format((int) $t['value']) ?></div>
                        <div class="text-xs uppercase tracking-wider font-semibold" style="color: var(--text-muted);"><?= e($t['label']) ?></div>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Members by city chart -->
            <div class="card" data-aos="fade-up" data-aos-delay="100">
                <h2 class="font-display font-bold text-xl mb-5">Members by city</h2>
                <div class="space-y-3">
                    <?php
                    $maxCount = max(array_column($cities, 'count') ?: [1]);
                    foreach ($cities as $c):
                        $name = preg_replace('/^[A-Z]+-/', '', $c['city_port']);
                        $pct = $maxCount > 0 ? min(100, round((int) $c['count'] / $maxCount * 100)) : 0;
                    ?>
                        <div>
                            <div class="flex items-center justify-between text-sm mb-1.5">
                                <span class="font-semibold" style="color: var(--text);"><?= e(ucfirst(strtolower($name))) ?></span>
                                <span class="text-xs font-bold" style="color: var(--accent);"><?= number_format((int) $c['count']) ?></span>
                            </div>
                            <div class="h-2 rounded-full overflow-hidden" style="background: var(--surface-2);">
                                <div class="h-full rounded-full transition-all duration-1000 ease-out"
                                     style="width: <?= $pct ?>%; background: linear-gradient(90deg, var(--accent), var(--highlight));"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Recent enquiries -->
            <div class="card" data-aos="fade-up" data-aos-delay="120">
                <div class="flex items-end justify-between mb-5">
                    <h2 class="font-display font-bold text-xl">Recent enquiries</h2>
                    <a href="<?= url('/admin/contact-enquiries') ?>" class="text-sm font-semibold" style="color: var(--accent);">View all →</a>
                </div>

                <?php if (empty($recentEnquiries)): ?>
                    <p class="text-sm text-center py-6" style="color: var(--text-soft);">No enquiries yet.</p>
                <?php else: ?>
                    <div class="space-y-2">
                        <?php foreach ($recentEnquiries as $r): ?>
                            <div class="surface-2 p-4 flex items-start gap-3">
                                <div class="card-icon !mb-0 !w-10 !h-10 flex-shrink-0"><i data-lucide="mail" class="w-4 h-4"></i></div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-2 flex-wrap">
                                        <div class="font-semibold truncate" style="color: var(--text);"><?= e($r['contact_name']) ?></div>
                                        <div class="text-xs" style="color: var(--text-muted);"><?= e(format_date($r['created_on'], 'd M Y H:i')) ?></div>
                                    </div>
                                    <div class="text-sm truncate" style="color: var(--accent);"><?= e($r['contact_email']) ?></div>
                                    <div class="text-sm truncate" style="color: var(--text-soft);"><?= e($r['contact_subject']) ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
