<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-20">
    <div class="container-eic max-w-4xl">
        <a href="<?= url('/press') ?>" class="inline-flex items-center gap-2 text-sm font-semibold mb-6" style="color: var(--accent);">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> All press releases
        </a>

        <article data-aos="fade-up">
            <span class="pill pill-amber mb-4"><?= e(format_date($item['date'])) ?></span>
            <h1 class="font-display font-extrabold mt-4 leading-tight" style="font-size: clamp(2rem, 4.5vw, 3.5rem);"><?= e($item['title']) ?></h1>

            <?php if (!empty($item['cover_image'])): ?>
                <div class="aspect-[16/9] my-8 overflow-hidden rounded-2xl">
                    <img src="<?= e(image_url($item['cover_image'], 'press')) ?>" alt="" class="w-full h-full object-cover">
                </div>
            <?php endif; ?>

            <div class="prose max-w-none mt-6" style="color: var(--text-soft); line-height: 1.8;">
                <?= nl2br(e($item['description'])) ?>
            </div>

            <?php if (!empty($images)): ?>
                <div class="mt-10 grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <?php foreach ($images as $img): ?>
                        <div class="aspect-square overflow-hidden rounded-xl">
                            <img src="<?= e(image_url($img['pr_all_images'] ?? '', 'press')) ?>" alt="" loading="lazy" class="w-full h-full object-cover">
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </article>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
