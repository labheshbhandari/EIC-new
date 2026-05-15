<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-20" style="min-height: 70vh; display: flex; align-items: center; background: var(--gradient-hero); position: relative; overflow: hidden;">
    <div class="hero-blob blob-1"></div>
    <div class="container-eic relative z-10 max-w-2xl">
        <div class="card glass text-center py-10" data-aos="fade-up">
            <div class="w-20 h-20 mx-auto mb-5 rounded-full flex items-center justify-center"
                 style="background: linear-gradient(135deg, var(--accent), var(--highlight)); color: white;">
                <i data-lucide="check" class="w-10 h-10"></i>
            </div>
            <h1 class="font-display font-extrabold text-3xl sm:text-4xl mb-3">Stall booking received!</h1>
            <p class="max-w-lg mx-auto mb-3" style="color: var(--text-soft);">
                Thanks for your interest in exhibiting at <strong><?= e($event['name']) ?></strong>. Our team will reach out within 1–2 working days with stall layout, pricing, and payment details.
            </p>
            <p class="max-w-lg mx-auto text-sm font-semibold" style="color: #C0392B;">
                Stall booking will be confirmed only after 100% advance payment to Exim Integrated Club (EIC).
            </p>
            <div class="mt-7 flex gap-3 justify-center flex-wrap">
                <a href="<?= url('/events/pune-june-2026') ?>" class="btn btn-primary">Back to event</a>
                <a href="<?= url('/contact') ?>" class="btn btn-ghost">Contact us</a>
            </div>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
