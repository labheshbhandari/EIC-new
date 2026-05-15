<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-20" style="min-height: 75vh; display: flex; align-items: center;">
    <div class="container-eic max-w-2xl text-center" data-aos="fade-up">
        <div class="font-display font-extrabold text-gradient" style="font-size: clamp(6rem, 18vw, 12rem); line-height: 1;">
            404
        </div>
        <h1 class="font-display font-bold text-3xl sm:text-4xl mt-4">Lost in transit.</h1>
        <p class="mt-4" style="color: var(--text-soft);">
            The page you're looking for has been rerouted, doesn't exist, or has set sail elsewhere.
        </p>
        <div class="mt-8 flex justify-center gap-3 flex-wrap">
            <a href="<?= url('/') ?>" class="btn btn-primary">
                <i data-lucide="home" class="w-4 h-4"></i> Back to homepage
            </a>
            <a href="<?= url('/contact') ?>" class="btn btn-ghost">
                <i data-lucide="message-circle" class="w-4 h-4"></i> Contact us
            </a>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
