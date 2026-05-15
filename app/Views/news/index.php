<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-20" style="background: var(--gradient-hero); position: relative; overflow: hidden;">
    <div class="hero-blob blob-2"></div>
    <div class="container-eic relative z-10">
        <div class="max-w-3xl" data-aos="fade-up">
            <span class="pill mb-4">Latest news</span>
            <h1 class="font-display font-extrabold leading-tight" style="font-size: clamp(2.25rem, 5vw, 4rem); color: var(--text);">
                Trade insights, port updates &amp; <span class="text-gradient">industry news</span>.
            </h1>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-eic">
        <?php if (empty($news)): ?>
            <div class="card text-center py-16">
                <i data-lucide="newspaper" class="w-12 h-12 mx-auto mb-4" style="color: var(--text-muted);"></i>
                <p style="color: var(--text-soft);">No news yet.</p>
            </div>
        <?php else: ?>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($news as $i => $n): ?>
                <a href="<?= url('/news/' . $n['news_id']) ?>" class="card group block" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 80 ?>">
                    <div class="aspect-video -mx-6 -mt-6 mb-5 overflow-hidden rounded-t-xl">
                        <img src="<?= e(image_url($n['cover_image'] ?? '', 'news')) ?>" alt="" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    </div>
                    <div class="text-xs font-semibold uppercase tracking-wider mb-2" style="color: var(--accent);"><?= e(format_date($n['date'])) ?></div>
                    <h3 class="font-display font-bold text-lg leading-snug mb-2"><?= e(str_excerpt($n['title'], 80)) ?></h3>
                    <p class="text-sm" style="color: var(--text-soft);"><?= e(str_excerpt($n['description'], 120)) ?></p>
                </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
