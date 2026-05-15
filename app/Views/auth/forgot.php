<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-20" style="min-height: 75vh; display: flex; align-items: center; background: var(--gradient-hero); position: relative; overflow: hidden;">
    <div class="hero-blob blob-2"></div>
    <div class="container-eic relative z-10 max-w-md">
        <div class="card glass" data-aos="fade-up">
            <span class="card-icon"><i data-lucide="key-round" class="w-5 h-5"></i></span>
            <h1 class="font-display font-bold text-2xl mb-2">Forgot your password?</h1>
            <p class="text-sm mb-6" style="color: var(--text-soft);">Enter the email address you registered with — we'll send a reset link.</p>

            <form action="<?= url('/forgot-password') ?>" method="POST" class="space-y-5" data-eic-form>
                <?= csrf_field() ?>
                <div>
                    <label class="form-label">Email address</label>
                    <input type="email" name="email" required class="form-input" value="<?= old('email') ?>">
                </div>
                <button class="btn btn-primary w-full" type="submit">Send reset link <i data-lucide="send" class="w-4 h-4"></i></button>
                <p class="text-center text-sm" style="color: var(--text-soft);">
                    Remembered? <a href="<?= url('/login') ?>" style="color: var(--accent);">Back to login</a>
                </p>
            </form>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
