<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-20" style="background: var(--gradient-hero); position: relative; overflow: hidden;">
    <div class="hero-blob blob-1"></div>
    <div class="container-eic relative z-10">
        <div class="max-w-3xl" data-aos="fade-up">
            <span class="pill mb-4">Press releases</span>
            <h1 class="font-display font-extrabold leading-tight" style="font-size: clamp(2.25rem, 5vw, 4rem); color: var(--text);">
                EIC in the <span class="text-gradient">press</span>.
            </h1>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-eic">
        <?php if (empty($items)): ?>
            <div class="card text-center py-16">
                <i data-lucide="megaphone" class="w-12 h-12 mx-auto mb-4" style="color: var(--text-muted);"></i>
                <p style="color: var(--text-soft);">No press releases yet.</p>
            </div>
        <?php else: ?>
        <div class="grid md:grid-cols-2 gap-6">
            <?php foreach ($items as $i => $p): ?>
                <a href="<?= url('/press/' . $p['pr_id']) ?>" class="card group block" data-aos="fade-up" data-aos-delay="<?= ($i % 2) * 80 ?>">
                    <div class="aspect-[16/9] -mx-6 -mt-6 mb-5 overflow-hidden rounded-t-xl">
                        <img src="<?= e(image_url($p['cover_image'] ?? '', 'press')) ?>" alt="" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition">
                    </div>
                    <div class="text-xs font-semibold uppercase tracking-wider mb-2" style="color: var(--accent);"><?= e(format_date($p['date'])) ?></div>
                    <h3 class="font-display font-bold text-xl leading-snug mb-2"><?= e($p['title']) ?></h3>
                    <p class="text-sm" style="color: var(--text-soft);"><?= e(str_excerpt($p['description'], 160)) ?></p>
                </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
