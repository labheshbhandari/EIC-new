<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-12">
    <div class="container-eic grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-3"><?php require __DIR__ . '/../partials/sidebar.php'; ?></div>

        <div class="lg:col-span-9 space-y-6">
            <div class="flex items-end justify-between flex-wrap gap-3" data-aos="fade-up">
                <div>
                    <h1 class="font-display font-extrabold text-3xl">Press Releases</h1>
                    <p style="color: var(--text-soft);"><?= number_format(count($rows)) ?> releases</p>
                </div>
                <a href="<?= url('/admin/press/create') ?>" class="btn btn-primary">
                    <i data-lucide="plus" class="w-4 h-4"></i> Add Release
                </a>
            </div>

            <?php if (empty($rows)): ?>
                <div class="card text-center py-12"><p style="color: var(--text-soft);">No press releases yet.</p></div>
            <?php else: ?>
                <div class="grid sm:grid-cols-2 gap-4" data-aos="fade-up">
                    <?php foreach ($rows as $r): ?>
                        <div class="card flex gap-4">
                            <div class="w-20 h-20 rounded-xl flex-shrink-0 overflow-hidden">
                                <img src="<?= e(image_url($r['cover_image'] ?? '', 'press')) ?>" alt="" class="w-full h-full object-cover">
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-xs font-semibold uppercase tracking-wider" style="color: var(--accent);">
                                    <?= e(format_date($r['date'])) ?>
                                </div>
                                <div class="font-display font-bold truncate"><?= e($r['title']) ?></div>
                                <div class="text-xs mt-1" style="color: var(--text-muted);">
                                    <?= (int) $r['_image_count'] ?> photo<?= $r['_image_count'] === 1 ? '' : 's' ?> ·
                                    <?= (int) ($r['status'] ?? 1) === 1 ? 'Published' : 'Draft' ?>
                                </div>
                                <div class="mt-3 flex gap-2">
                                    <a href="<?= url('/admin/press/' . $r['pr_id'] . '/edit') ?>" class="btn btn-ghost btn-sm">
                                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i> Edit
                                    </a>
                                    <form action="<?= url('/admin/press/' . $r['pr_id'] . '/delete') ?>" method="POST"
                                          onsubmit="return confirm('Delete this press release?')" class="inline">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-ghost btn-sm" type="submit" style="color: #E04F5F;">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
