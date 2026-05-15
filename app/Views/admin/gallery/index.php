<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-12">
    <div class="container-eic grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-3"><?php require __DIR__ . '/../partials/sidebar.php'; ?></div>

        <div class="lg:col-span-9 space-y-6">
            <div class="flex items-end justify-between flex-wrap gap-3" data-aos="fade-up">
                <div>
                    <h1 class="font-display font-extrabold text-3xl">Galleries</h1>
                    <p style="color: var(--text-soft);"><?= number_format(count($rows)) ?> galleries · most recent first</p>
                </div>
                <a href="<?= url('/admin/gallery/create') ?>" class="btn btn-primary">
                    <i data-lucide="plus" class="w-4 h-4"></i> Add Gallery
                </a>
            </div>

            <?php if (empty($rows)): ?>
                <div class="card text-center py-12"><p style="color: var(--text-soft);">No galleries yet.</p></div>
            <?php else: ?>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4" data-aos="fade-up">
                    <?php foreach ($rows as $g): ?>
                        <div class="card">
                            <div class="aspect-[4/3] -mx-6 -mt-6 mb-4 overflow-hidden rounded-t-xl">
                                <img src="<?= e(image_url($g['cover_img'] ?? '', 'gallery')) ?>" alt="" class="w-full h-full object-cover">
                            </div>
                            <div class="text-xs font-semibold uppercase tracking-wider mb-1" style="color: var(--accent);">
                                <?= e(format_date($g['date'])) ?> · <?= (int) $g['_image_count'] ?> photo<?= $g['_image_count'] === 1 ? '' : 's' ?>
                            </div>
                            <div class="font-display font-bold truncate"><?= e($g['name']) ?></div>
                            <?php if (!empty($g['event_name'])): ?>
                                <div class="text-xs mt-1 truncate" style="color: var(--text-muted);">
                                    <i data-lucide="link" class="w-3 h-3 inline"></i> Linked to: <?= e($g['event_name']) ?>
                                </div>
                            <?php endif; ?>
                            <div class="mt-3 flex gap-2 flex-wrap">
                                <a href="<?= url('/admin/gallery/' . $g['gallery_id'] . '/edit') ?>" class="btn btn-ghost btn-sm">
                                    <i data-lucide="pencil" class="w-3.5 h-3.5"></i> Edit
                                </a>
                                <form action="<?= url('/admin/gallery/' . $g['gallery_id'] . '/delete') ?>" method="POST"
                                      onsubmit="return confirm('Delete this gallery and all its images?')" class="inline">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-ghost btn-sm" type="submit" style="color: #E04F5F;">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
