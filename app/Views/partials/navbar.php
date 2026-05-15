<?php
$isAuthed = \App\Core\Auth::isMember();
$navLinks = [
    'Home'      => '/',
    'About'     => '/about',
    'Events'    => '/events',
    'Gallery'   => '/gallery',
    'News'      => '/news',
    'Press'     => '/press',
    'Contact'   => '/contact',
];
?>
<nav id="navbar" class="navbar">
    <div class="container-eic flex items-center justify-between py-4">
        <!-- Logo -->
        <a href="<?= url('/') ?>" class="flex items-center gap-2.5 group" aria-label="Exim Integrated Club Home">
            <span class="relative inline-flex w-10 h-10 items-center justify-center rounded-xl"
                  style="background: linear-gradient(135deg, var(--brand-navy), var(--brand-navy-700)); box-shadow: var(--shadow-sm);">
                <svg viewBox="0 0 32 32" class="w-6 h-6" aria-hidden="true">
                    <path d="M16 4 L28 11 L28 21 L16 28 L4 21 L4 11 Z" fill="none" stroke="var(--brand-teal)" stroke-width="2"/>
                    <text x="16" y="20" text-anchor="middle" font-family="Plus Jakarta Sans" font-size="11" font-weight="800" fill="var(--brand-teal)">E</text>
                </svg>
            </span>
            <div class="hidden sm:block leading-tight">
                <div class="font-display font-bold text-base" style="color: var(--text);">EXIM Integrated Club</div>
                <div class="text-[11px] uppercase tracking-wider" style="color: var(--text-muted);">Connecting Trade Professionals</div>
            </div>
            <div class="block sm:hidden font-display font-bold text-base" style="color: var(--text);">EIC</div>
        </a>

        <!-- Desktop Nav -->
        <div class="hidden lg:flex items-center gap-7">
            <?php foreach ($navLinks as $label => $path): ?>
                <a href="<?= url($path) ?>" class="nav-link <?= (current_url() === $path || ($path !== '/' && is_active(trim($path,'/')))) ? 'active' : '' ?>">
                    <?= e($label) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Right cluster -->
        <div class="flex items-center gap-2 sm:gap-3">
            <button data-theme-toggle class="theme-toggle" aria-label="Toggle theme" type="button">
                <svg class="icon-moon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                <svg class="icon-sun"  xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><path stroke-linecap="round" d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
            </button>

            <?php if ($isAuthed): ?>
                <a href="<?= url('/member/dashboard') ?>" class="hidden sm:inline-flex btn btn-ghost btn-sm">
                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                    Dashboard
                </a>
                <form action="<?= url('/logout') ?>" method="POST" class="hidden sm:block">
                    <?= csrf_field() ?>
                    <button class="btn btn-outline btn-sm" type="submit">Logout</button>
                </form>
            <?php else: ?>
                <a href="<?= url('/login') ?>" class="hidden sm:inline-flex btn btn-ghost btn-sm">Login</a>
                <a href="<?= url('/register') ?>" class="hidden sm:inline-flex btn btn-primary btn-sm">
                    Join the Club
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            <?php endif; ?>

            <!-- Mobile menu trigger -->
            <button id="mobile-menu-toggle" class="lg:hidden theme-toggle" aria-label="Open menu" type="button">
                <i data-lucide="menu" class="w-5 h-5"></i>
            </button>
        </div>
    </div>
</nav>

<!-- Mobile Menu -->
<div id="mobile-menu" class="mobile-menu lg:hidden">
    <button id="mobile-menu-close" class="absolute top-5 right-5 theme-toggle" aria-label="Close menu" type="button">
        <i data-lucide="x" class="w-5 h-5"></i>
    </button>
    <div class="container-eic">
        <a href="<?= url('/') ?>" class="flex items-center gap-2.5 mb-8">
            <span class="inline-flex w-10 h-10 items-center justify-center rounded-xl" style="background: var(--brand-navy);">
                <span class="text-teal font-bold" style="color: var(--brand-teal);">E</span>
            </span>
            <span class="font-display font-bold">EXIM Integrated Club</span>
        </a>

        <?php foreach ($navLinks as $label => $path): ?>
            <a href="<?= url($path) ?>" class="nav-link"><?= e($label) ?></a>
        <?php endforeach; ?>

        <div class="mt-8 flex flex-col gap-3">
            <?php if ($isAuthed): ?>
                <a href="<?= url('/member/dashboard') ?>" class="btn btn-primary">Dashboard</a>
                <form action="<?= url('/logout') ?>" method="POST"><?= csrf_field() ?><button class="btn btn-outline w-full" type="submit">Logout</button></form>
            <?php else: ?>
                <a href="<?= url('/login') ?>" class="btn btn-ghost">Login</a>
                <a href="<?= url('/register') ?>" class="btn btn-primary">Join the Club</a>
            <?php endif; ?>
        </div>
    </div>
</div>
