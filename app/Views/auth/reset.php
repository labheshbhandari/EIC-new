<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-20" style="min-height: 75vh; display: flex; align-items: center; background: var(--gradient-hero); position: relative; overflow: hidden;">
    <div class="hero-blob blob-1"></div>
    <div class="container-eic relative z-10 max-w-md">
        <div class="card glass" data-aos="fade-up">
            <span class="card-icon"><i data-lucide="lock" class="w-5 h-5"></i></span>
            <h1 class="font-display font-bold text-2xl mb-2">Set a new password</h1>
            <p class="text-sm mb-6" style="color: var(--text-soft);">Pick a strong password — at least 8 characters.</p>

            <form action="<?= url('/reset-password') ?>" method="POST" class="space-y-5" data-eic-form>
                <?= csrf_field() ?>
                <input type="hidden" name="token" value="<?= e($token) ?>">

                <?php
                $name = 'password';
                $label = 'New password';
                $autocomplete = 'new-password';
                $minlength = 8;
                require __DIR__ . '/../partials/password_input.php';
                ?>

                <?php
                $name = 'password_confirmation';
                $label = 'Confirm new password';
                $autocomplete = 'new-password';
                $minlength = 8;
                require __DIR__ . '/../partials/password_input.php';
                ?>

                <button class="btn btn-primary w-full" type="submit">Reset password</button>
            </form>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
