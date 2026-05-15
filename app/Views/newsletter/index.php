<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-20" style="min-height: 65vh; display: flex; align-items: center; background: var(--gradient-hero); position: relative; overflow: hidden;">
    <div class="hero-blob blob-1"></div>
    <div class="container-eic relative z-10 max-w-2xl text-center" data-aos="fade-up">
        <span class="pill mb-4">Newsletter</span>
        <h1 class="font-display font-extrabold mt-2" style="font-size: clamp(2rem, 5vw, 3.5rem);">Stay in the loop.</h1>
        <p class="mt-4 text-lg" style="color: var(--text-soft);">Monthly digest with port news, member spotlights, training schedules and event invites.</p>

        <form action="<?= url('/newsletter/subscribe') ?>" method="POST" class="mt-8 flex gap-3 max-w-md mx-auto" data-eic-form>
            <?= csrf_field() ?>
            <input type="email" name="email" required placeholder="you@company.com" class="form-input flex-1">
            <button class="btn btn-primary" type="submit">Subscribe <i data-lucide="send" class="w-4 h-4"></i></button>
        </form>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
