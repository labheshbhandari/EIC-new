<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-20" style="position: relative; overflow: hidden; min-height: 85vh; display: flex; align-items: center; background: var(--gradient-hero);">
    <div class="hero-blob blob-1"></div>
    <div class="hero-blob blob-2"></div>

    <div class="container-eic relative z-10">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <!-- Left: pitch -->
            <div data-aos="fade-right" class="hidden lg:block">
                <span class="pill mb-4">Members area</span>
                <h1 class="font-display font-extrabold leading-tight" style="font-size: clamp(2.25rem, 4vw, 3.5rem); color: var(--text);">
                    Welcome back to <span class="text-gradient">EXIM Integrated Club</span>.
                </h1>
                <p class="mt-6 text-lg" style="color: var(--text-soft);">
                    Sign in to access your dashboard, event registrations, certificates, and the member directory.
                </p>

                <div class="mt-10 space-y-4">
                    <?php
                    $perks = [
                        ['icon' => 'calendar', 'text' => 'Browse and register for upcoming events'],
                        ['icon' => 'users', 'text' => 'Search the verified member directory'],
                        ['icon' => 'award', 'text' => 'Download certificates and receipts'],
                    ];
                    foreach ($perks as $p): ?>
                        <div class="flex items-center gap-3">
                            <span class="card-icon !mb-0 !w-9 !h-9"><i data-lucide="<?= e($p['icon']) ?>" class="w-4 h-4"></i></span>
                            <span style="color: var(--text);"><?= e($p['text']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Right: form -->
            <div data-aos="fade-left" class="max-w-md mx-auto w-full">
                <div class="card glass">
                    <div class="text-center mb-6">
                        <span class="card-icon mx-auto"><i data-lucide="log-in" class="w-5 h-5"></i></span>
                        <h2 class="font-display font-bold text-2xl">Sign in</h2>
                        <p class="text-sm" style="color: var(--text-soft);">Enter your registered email and password.</p>
                    </div>

                    <form action="<?= url('/login') ?>" method="POST" class="space-y-5" data-eic-form>
                        <?= csrf_field() ?>

                        <div>
                            <label class="form-label">Email address</label>
                            <input type="email" name="email" autocomplete="email" required class="form-input" value="<?= old('email') ?>" placeholder="you@company.com">
                        </div>

                        <?php
                        $name = 'password';
                        $label = 'Password';
                        $autocomplete = 'current-password';
                        $rightLink = ['href' => url('/forgot-password'), 'text' => 'Forgot?'];
                        require __DIR__ . '/../partials/password_input.php';
                        ?>

                        <button type="submit" class="btn btn-primary w-full btn-lg">
                            Sign in <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </button>

                        <p class="text-center text-sm" style="color: var(--text-soft);">
                            Not a member yet? <a href="<?= url('/register') ?>" class="font-semibold" style="color: var(--accent);">Join the club</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
