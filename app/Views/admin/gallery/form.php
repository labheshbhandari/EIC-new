<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<?php
$isEdit = $gallery !== null;
$action = $isEdit ? url('/admin/gallery/' . $gallery['gallery_id'] . '/update') : url('/admin/gallery/store');
$preselectEventId = $_GET['event_id'] ?? ($gallery['event_id'] ?? '');
?>

<section class="section pt-12">
    <div class="container-eic grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-3"><?php require __DIR__ . '/../partials/sidebar.php'; ?></div>

        <div class="lg:col-span-9 space-y-6">
            <a href="<?= url('/admin/gallery') ?>" class="inline-flex items-center gap-2 text-sm font-semibold" style="color: var(--accent);">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to galleries
            </a>

            <h1 class="font-display font-extrabold text-3xl"><?= $isEdit ? 'Edit Gallery' : 'Add Gallery' ?></h1>

            <div class="card" data-aos="fade-up">
                <form action="<?= e($action) ?>" method="POST" enctype="multipart/form-data" class="space-y-5" data-eic-form>
                    <?= csrf_field() ?>

                    <div class="grid sm:grid-cols-2 gap-5">
                        <div>
                            <label class="form-label">Gallery name *</label>
                            <input type="text" name="name" required class="form-input <?= error_for('name') ? 'is-invalid' : '' ?>"
                                   value="<?= e(old('name', $gallery['name'] ?? '')) ?>" maxlength="225">
                        </div>
                        <div>
                            <label class="form-label">Date *</label>
                            <input type="date" name="date" required class="form-input <?= error_for('date') ? 'is-invalid' : '' ?>"
                                   value="<?= e(old('date', $gallery['date'] ?? '')) ?>">
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Linked event (optional)</label>
                        <select name="event_id" class="form-select">
                            <option value="">— Standalone gallery —</option>
                            <?php foreach ($events as $ev): ?>
                                <option value="<?= (int) $ev['event_id'] ?>" <?= (int) $preselectEventId === (int) $ev['event_id'] ? 'selected' : '' ?>>
                                    <?= e($ev['event_name']) ?> · <?= e(format_date($ev['date_of_event'] ?: $ev['event_date'])) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="text-xs mt-1" style="color: var(--text-muted);">When linked, the public event detail page will show a "View Gallery" button.</div>
                    </div>

                    <div>
                        <label class="form-label">Cover image <?= $isEdit ? '(leave empty to keep existing)' : '' ?></label>
                        <input type="file" name="cover_img" accept="image/*" class="form-input">
                        <?php if ($isEdit && !empty($gallery['cover_img'])): ?>
                            <div class="mt-3">
                                <img src="<?= e(image_url($gallery['cover_img'], 'gallery')) ?>" alt="" class="w-40 h-32 object-cover rounded-lg" style="border: 1px solid var(--border);">
                            </div>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label class="form-label">Add photos to this gallery</label>
                        <input type="file" name="images[]" multiple accept="image/*" class="form-input">
                        <div class="text-xs mt-1" style="color: var(--text-muted);">Select multiple images at once. JPG/PNG/WebP up to 10MB each.</div>
                    </div>

                    <div class="flex gap-3 pt-3">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i data-lucide="check" class="w-4 h-4"></i> <?= $isEdit ? 'Save changes' : 'Create gallery' ?>
                        </button>
                        <a href="<?= url('/admin/gallery') ?>" class="btn btn-ghost btn-lg">Cancel</a>
                    </div>
                </form>
            </div>

            <?php if ($isEdit && !empty($images)): ?>
                <div class="card" data-aos="fade-up">
                    <h2 class="font-display font-bold text-xl mb-4"><?= count($images) ?> photo<?= count($images) === 1 ? '' : 's' ?> in this gallery</h2>
                    <div class="grid grid-cols-3 sm:grid-cols-4 gap-3">
                        <?php foreach ($images as $img): ?>
                            <div class="relative group">
                                <div class="aspect-square overflow-hidden rounded-lg" style="background: var(--surface-2);">
                                    <img src="<?= e(image_url($img['all_images'], 'gallery')) ?>" alt="" loading="lazy" class="w-full h-full object-cover">
                                </div>
                                <form action="<?= url('/admin/gallery/image/' . $img['gal_img_id'] . '/delete') ?>" method="POST"
                                      onsubmit="return confirm('Remove this image?')"
                                      class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="theme-toggle" style="background: rgba(224,79,95,.9); color: white; border: none;" title="Delete image">
                                        <i data-lucide="x" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
