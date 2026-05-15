<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-20">
    <div class="container-eic">
        <a href="<?= url('/gallery') ?>" class="inline-flex items-center gap-2 text-sm font-semibold mb-6" style="color: var(--accent);">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> All galleries
        </a>

        <header class="mb-10" data-aos="fade-up">
            <span class="pill mb-3"><?= e(format_date($gallery['date'])) ?></span>
            <h1 class="font-display font-extrabold mt-2" style="font-size: clamp(2rem, 4.5vw, 3.5rem);"><?= e($gallery['name']) ?></h1>
        </header>

        <?php if (empty($images)): ?>
            <p style="color: var(--text-soft);">No images available.</p>
        <?php else: ?>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3" x-data="{ open: false, src: '' }">
            <?php foreach ($images as $i => $img): $src = image_url($img['all_images'] ?? '', 'gallery'); ?>
                <button type="button"
                        class="aspect-square overflow-hidden rounded-xl group"
                        @click="open = true; src = '<?= e($src) ?>'"
                        data-aos="zoom-in" data-aos-delay="<?= ($i % 4) * 60 ?>">
                    <img src="<?= e($src) ?>" alt="" loading="lazy" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                </button>
            <?php endforeach; ?>

            <!-- Lightbox -->
            <div x-show="open" x-cloak @click="open = false" @keydown.escape.window="open = false"
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 cursor-zoom-out" style="background: rgba(0,0,0,.85); backdrop-filter: blur(8px);">
                <img :src="src" class="max-w-full max-h-full rounded-xl shadow-2xl" alt="">
                <button type="button" @click.stop="open = false" class="absolute top-6 right-6 theme-toggle"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
