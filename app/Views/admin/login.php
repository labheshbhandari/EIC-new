<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-20" style="min-height: 85vh; display: flex; align-items: center; background: var(--gradient-hero); position: relative; overflow: hidden;">
    <div class="hero-blob blob-1"></div>
    <div class="container-eic relative z-10 max-w-md">
        <div class="card glass" data-aos="fade-up">
            <div class="text-center mb-6">
                <span class="card-icon mx-auto"><i data-lucide="shield-check" class="w-5 h-5"></i></span>
                <h1 class="font-display font-bold text-2xl">Admin Sign In</h1>
                <p class="text-sm" style="color: var(--text-soft);">Restricted area · authorised personnel only</p>
            </div>

            <form action="<?= url('/admin/login') ?>" method="POST" class="space-y-5" data-eic-form>
                <?= csrf_field() ?>
                <div>
                    <label class="form-label">Username or email</label>
                    <input type="text" name="username" required class="form-input" value="<?= old('username') ?>" autocomplete="username">
                </div>
                <?php
                $name = 'password';
                $label = 'Password';
                $autocomplete = 'current-password';
                require __DIR__ . '/../partials/password_input.php';
                ?>
                <button type="submit" class="btn btn-primary w-full btn-lg">Sign in <i data-lucide="lock" class="w-4 h-4"></i></button>
                <p class="text-center text-xs" style="color: var(--text-muted);">Failed attempts are logged and rate-limited.</p>
            </form>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
