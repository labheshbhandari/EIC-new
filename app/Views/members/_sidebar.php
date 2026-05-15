<?php
$nav = [
    ['/member/dashboard',     'layout-dashboard', 'Dashboard'],
    ['/member/profile',       'user',             'My Profile'],
    ['/member/registrations', 'ticket',           'My Registrations'],
    ['/member/certificates',  'award',            'Certificates'],
];
?>
<aside class="surface p-2 sticky top-24" data-aos="fade-right">
    <div class="p-4 border-b" style="border-color: var(--border);">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-full flex items-center justify-center font-bold"
                 style="background: linear-gradient(135deg, var(--accent), var(--highlight)); color: white;">
                <?= initials(($member['f_name'] ?? '') . ' ' . ($member['l_name'] ?? '')) ?>
            </div>
            <div class="min-w-0">
                <div class="font-display font-semibold truncate"><?= e(trim(($member['f_name'] ?? '') . ' ' . ($member['l_name'] ?? ''))) ?></div>
                <div class="text-xs truncate" style="color: var(--text-muted);"><?= e($member['eximid'] ?? '') ?></div>
            </div>
        </div>
    </div>
    <nav class="p-2 space-y-1">
        <?php foreach ($nav as [$path, $icon, $label]):
            $active = current_url() === $path || str_contains(current_url(), $path);
        ?>
            <a href="<?= url($path) ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition"
               style="<?= $active
                   ? 'background: color-mix(in srgb, var(--accent) 15%, transparent); color: var(--accent);'
                   : 'color: var(--text-soft);' ?>">
                <i data-lucide="<?= e($icon) ?>" class="w-4 h-4"></i>
                <?= e($label) ?>
            </a>
        <?php endforeach; ?>
        <form action="<?= url('/logout') ?>" method="POST" class="pt-2">
            <?= csrf_field() ?>
            <button class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition hover:bg-red-50 dark:hover:bg-red-900/10" style="color: var(--text-soft);">
                <i data-lucide="log-out" class="w-4 h-4"></i> Logout
            </button>
        </form>
    </nav>
</aside>
