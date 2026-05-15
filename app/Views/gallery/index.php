<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-20" style="background: var(--gradient-hero); position: relative; overflow: hidden;">
    <div class="hero-blob blob-1"></div>
    <div class="container-eic relative z-10">
        <div class="max-w-3xl" data-aos="fade-up">
            <span class="pill mb-4">Photo Gallery</span>
            <h1 class="font-display font-extrabold leading-tight" style="font-size: clamp(2.25rem, 5vw, 4rem); color: var(--text);">
                Moments from our <span class="text-gradient">events &amp; meetups</span>.
            </h1>
            <p class="mt-6 text-lg" style="color: var(--text-soft);">
                Snapshots from Get-Togethers, exhibitions, training programs and community gatherings across India.
            </p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-eic">
        <?php if (empty($galleries)): ?>
            <div class="card text-center py-16">
                <i data-lucide="image-off" class="w-12 h-12 mx-auto mb-4" style="color: var(--text-muted);"></i>
                <p style="color: var(--text-soft);">No galleries published yet.</p>
            </div>
        <?php else: ?>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($galleries as $i => $g): ?>
                <a href="<?= url('/gallery/' . $g['gallery_id']) ?>" class="group block" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 100 ?>">
                    <div class="aspect-[4/3] overflow-hidden rounded-2xl">
                        <img src="<?= e(image_url($g['cover_img'] ?? '', 'gallery')) ?>" alt="<?= e($g['name']) ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    </div>
                    <div class="mt-4">
                        <div class="text-xs font-semibold uppercase tracking-wider mb-1" style="color: var(--accent);"><?= e(format_date($g['date'])) ?></div>
                        <h3 class="font-display font-bold text-lg leading-tight"><?= e($g['name']) ?></h3>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
