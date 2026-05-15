<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-12">
    <div class="container-eic grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-3"><?php require __DIR__ . '/../partials/sidebar.php'; ?></div>

        <div class="lg:col-span-9 space-y-6">
            <div data-aos="fade-up">
                <h1 class="font-display font-extrabold text-3xl">Sliders</h1>
                <p style="color: var(--text-soft);">Manage the marquees that scroll on the home page.</p>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <?php foreach ($stats as $type => $s): ?>
                    <a href="<?= url('/admin/sliders/' . $type) ?>" class="card group block" data-aos="fade-up">
                        <div class="flex items-start justify-between mb-3">
                            <span class="card-icon !mb-0"><i data-lucide="<?= $type === 'promotions' ? 'megaphone' : 'camera' ?>" class="w-5 h-5"></i></span>
                            <i data-lucide="arrow-up-right" class="w-4 h-4 opacity-50 group-hover:opacity-100" style="color: var(--accent);"></i>
                        </div>
                        <h2 class="font-display font-bold text-xl"><?= e($s['config']['label']) ?></h2>
                        <p class="text-sm mt-1 mb-4" style="color: var(--text-soft);"><?= e($s['config']['description']) ?></p>
                        <div class="flex gap-4 text-sm">
                            <div>
                                <span class="text-2xl font-display font-extrabold" style="color: var(--accent);"><?= number_format($s['active']) ?></span>
                                <span style="color: var(--text-muted);"> / <?= number_format($s['total']) ?> active</span>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
