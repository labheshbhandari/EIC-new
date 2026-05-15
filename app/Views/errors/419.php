<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-20" style="min-height: 75vh; display: flex; align-items: center;">
    <div class="container-eic max-w-2xl text-center" data-aos="fade-up">
        <div class="font-display font-extrabold text-gradient" style="font-size: clamp(6rem, 18vw, 12rem); line-height: 1;">419</div>
        <h1 class="font-display font-bold text-3xl sm:text-4xl mt-4">Session expired.</h1>
        <p class="mt-4" style="color: var(--text-soft);">For your security, please refresh the page and try submitting again.</p>
        <div class="mt-8 flex gap-3 justify-center">
            <a href="<?= url('/') ?>" class="btn btn-primary">Home</a>
            <button onclick="history.back()" class="btn btn-ghost" type="button">Go back</button>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
