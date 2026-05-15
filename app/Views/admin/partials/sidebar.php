<?php
$navAdmin = [
    ['/admin/dashboard',         'layout-dashboard', 'Dashboard'],
    ['/admin/members',           'users',            'Members'],
    ['/admin/contact-enquiries', 'mail',             'Enquiries'],
    ['/admin/events',            'calendar',         'Past Events'],
    ['/admin/gallery',           'images',           'Galleries'],
    ['/admin/news',              'newspaper',        'News'],
    ['/admin/press',             'megaphone',        'Press Releases'],
    ['/admin/sliders',           'gallery-horizontal-end', 'Home Sliders'],
    ['/admin/pune-event',        'sparkles',         'Pune Event 2026'],
    ['/admin/settings',          'settings-2',       'Settings'],
];
$adminUser = \App\Core\Auth::admin() ?? [];
?>
<aside class="surface p-3 sticky top-24 space-y-2" data-aos="fade-right">
    <div class="px-2 pb-3 border-b" style="border-color: var(--border);">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-sm"
                 style="background: linear-gradient(135deg, var(--brand-navy), var(--brand-teal)); color: white;">
                <?= initials($adminUser['full_name'] ?? $adminUser['username'] ?? 'A') ?>
            </div>
            <div class="min-w-0">
                <div class="font-semibold text-sm truncate"><?= e($adminUser['full_name'] ?? $adminUser['username'] ?? 'Admin') ?></div>
                <div class="text-xs truncate" style="color: var(--text-muted);"><?= e($adminUser['user_role'] ?? 'admin') ?></div>
            </div>
        </div>
    </div>

    <nav class="space-y-0.5">
        <?php foreach ($navAdmin as [$path, $icon, $label]):
            $active = current_url() === $path || str_contains(current_url(), $path);
        ?>
            <a href="<?= url($path) ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition"
               style="<?= $active
                   ? 'background: color-mix(in srgb, var(--accent) 15%, transparent); color: var(--accent);'
                   : 'color: var(--text-soft);' ?>">
                <i data-lucide="<?= e($icon) ?>" class="w-4 h-4"></i> <?= e($label) ?>
            </a>
        <?php endforeach; ?>
        <form action="<?= url('/admin/logout') ?>" method="POST" class="pt-2">
            <?= csrf_field() ?>
            <button class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition" style="color: var(--text-soft);">
                <i data-lucide="log-out" class="w-4 h-4"></i> Logout
            </button>
        </form>
    </nav>
</aside>
