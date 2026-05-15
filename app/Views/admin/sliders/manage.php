<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<?php $imageCol = $cfg['image_col']; $pkCol = $cfg['pk']; ?>

<section class="section pt-12">
    <div class="container-eic grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-3"><?php require __DIR__ . '/../partials/sidebar.php'; ?></div>

        <div class="lg:col-span-9 space-y-6">
            <a href="<?= url('/admin/sliders') ?>" class="inline-flex items-center gap-2 text-sm font-semibold" style="color: var(--accent);">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> All sliders
            </a>

            <div data-aos="fade-up">
                <span class="pill"><?= e(ucfirst($type)) ?></span>
                <h1 class="font-display font-extrabold text-3xl mt-2"><?= e($cfg['label']) ?></h1>
                <p style="color: var(--text-soft);"><?= e($cfg['description']) ?></p>
            </div>

            <!-- Upload form -->
            <div class="card" data-aos="fade-up">
                <h2 class="font-display font-bold text-xl mb-5">Upload new image</h2>
                <form action="<?= url('/admin/sliders/' . $type . '/upload') ?>" method="POST" enctype="multipart/form-data" class="space-y-5" data-eic-form>
                    <?= csrf_field() ?>
                    <div class="grid sm:grid-cols-3 gap-5">
                        <div class="sm:col-span-1">
                            <label class="form-label">Sequence number *</label>
                            <input type="number" name="sequence" required class="form-input" value="<?= count($rows) + 1 ?>" min="0" max="9999">
                            <div class="text-xs mt-1" style="color: var(--text-muted);">Lower number = appears earlier in the marquee.</div>
                        </div>
                        <div class="sm:col-span-1">
                            <label class="form-label">Status *</label>
                            <select name="status" required class="form-select">
                                <option value="1" selected>1 — Active (visible on site)</option>
                                <option value="0">0 — Inactive (hidden)</option>
                            </select>
                        </div>
                        <div class="sm:col-span-1">
                            <label class="form-label">Image file *</label>
                            <input type="file" name="image" required accept="image/*" class="form-input">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="upload" class="w-4 h-4"></i> Upload image
                    </button>
                </form>
            </div>

            <!-- Existing images -->
            <div class="card" data-aos="fade-up">
                <div class="flex items-center justify-between mb-5 flex-wrap gap-3">
                    <div>
                        <h2 class="font-display font-bold text-xl">Existing images</h2>
                        <p class="text-sm" style="color: var(--text-soft);">
                            <?= number_format(count($rows)) ?> total ·
                            <?= number_format(count(array_filter($rows, fn($r) => (int) $r['status'] === 1))) ?> active ·
                            sorted by status, then sequence
                        </p>
                    </div>
                </div>

                <?php if (empty($rows)): ?>
                    <p class="text-center py-10" style="color: var(--text-soft);">No images yet — upload one above.</p>
                <?php else: ?>
                    <div class="space-y-3">
                        <?php foreach ($rows as $r): $isActive = (int) $r['status'] === 1; ?>
                            <div class="surface-2 p-4 flex items-center gap-4 flex-wrap" style="border: 1px solid var(--border); border-radius: 0.85rem; <?= $isActive ? '' : 'opacity: .55;' ?>">
                                <!-- Thumbnail -->
                                <div class="w-24 h-16 rounded-lg overflow-hidden flex-shrink-0" style="background: var(--surface);">
                                    <img src="<?= e(image_url($r[$imageCol] ?? '', 'event')) ?>" alt="" class="w-full h-full object-cover">
                                </div>

                                <!-- Path + status -->
                                <div class="flex-1 min-w-[200px]">
                                    <div class="text-xs font-mono truncate" style="color: var(--text-muted);"><?= e($r[$imageCol]) ?></div>
                                    <div class="mt-1">
                                        <?php if ($isActive): ?>
                                            <span class="pill" style="font-size: .7rem;">● Active (status 1)</span>
                                        <?php else: ?>
                                            <span class="pill pill-neutral" style="font-size: .7rem;">○ Inactive (status 0)</span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Edit form -->
                                <form action="<?= url('/admin/sliders/' . $type . '/' . $r[$pkCol] . '/update') ?>" method="POST" class="flex items-end gap-2 flex-wrap">
                                    <?= csrf_field() ?>
                                    <div>
                                        <label class="form-label" style="font-size: .7rem; margin-bottom: .15rem;">Sequence</label>
                                        <input type="number" name="sequence" value="<?= e($r['sequence']) ?>" class="form-input" style="width: 80px; padding: .4rem .6rem;" min="0" max="9999">
                                    </div>
                                    <div>
                                        <label class="form-label" style="font-size: .7rem; margin-bottom: .15rem;">Status</label>
                                        <select name="status" class="form-select" style="width: 130px; padding: .4rem .6rem;">
                                            <option value="1" <?= $isActive ? 'selected' : '' ?>>1 — On</option>
                                            <option value="0" <?= !$isActive ? 'selected' : '' ?>>0 — Off</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-ghost btn-sm" title="Save changes">
                                        <i data-lucide="save" class="w-3.5 h-3.5"></i>
                                    </button>
                                </form>

                                <!-- Toggle + Delete -->
                                <form action="<?= url('/admin/sliders/' . $type . '/' . $r[$pkCol] . '/toggle') ?>" method="POST" class="inline">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-ghost btn-sm" title="<?= $isActive ? 'Disable' : 'Enable' ?>">
                                        <i data-lucide="<?= $isActive ? 'eye-off' : 'eye' ?>" class="w-3.5 h-3.5"></i>
                                    </button>
                                </form>
                                <form action="<?= url('/admin/sliders/' . $type . '/' . $r[$pkCol] . '/delete') ?>" method="POST"
                                      onsubmit="return confirm('Delete this image permanently?')" class="inline">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-ghost btn-sm" title="Delete" style="color: #E04F5F;">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    </button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
