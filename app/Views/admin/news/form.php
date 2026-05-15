<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<?php $isEdit = $news !== null; $action = $isEdit ? url('/admin/news/' . $news['news_id'] . '/update') : url('/admin/news/store'); ?>

<section class="section pt-12">
    <div class="container-eic grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-3"><?php require __DIR__ . '/../partials/sidebar.php'; ?></div>

        <div class="lg:col-span-9 space-y-6">
            <a href="<?= url('/admin/news') ?>" class="inline-flex items-center gap-2 text-sm font-semibold" style="color: var(--accent);">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to news
            </a>

            <h1 class="font-display font-extrabold text-3xl"><?= $isEdit ? 'Edit Article' : 'Add Article' ?></h1>

            <div class="card" data-aos="fade-up">
                <form action="<?= e($action) ?>" method="POST" enctype="multipart/form-data" class="space-y-5" data-eic-form>
                    <?= csrf_field() ?>

                    <div>
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" required class="form-input <?= error_for('title') ? 'is-invalid' : '' ?>"
                               value="<?= e(old('title', $news['title'] ?? '')) ?>" maxlength="225">
                    </div>

                    <div class="grid sm:grid-cols-2 gap-5">
                        <div>
                            <label class="form-label">Date *</label>
                            <input type="date" name="date" required class="form-input <?= error_for('date') ? 'is-invalid' : '' ?>"
                                   value="<?= e(old('date', $news['date'] ?? date('Y-m-d'))) ?>">
                        </div>
                        <div>
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="1" <?= (int) old('status', $news['status'] ?? 1) === 1 ? 'selected' : '' ?>>Published</option>
                                <option value="0" <?= (int) old('status', $news['status'] ?? 1) === 0 ? 'selected' : '' ?>>Draft</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Description / body *</label>
                        <textarea name="description" rows="10" required class="form-textarea <?= error_for('description') ? 'is-invalid' : '' ?>"><?= e(old('description', $news['description'] ?? '')) ?></textarea>
                    </div>

                    <div>
                        <label class="form-label">Cover image <?= $isEdit ? '(leave empty to keep existing)' : '' ?></label>
                        <input type="file" name="cover_image" accept="image/*" class="form-input">
                        <?php if ($isEdit && !empty($news['cover_image'])): ?>
                            <div class="mt-3">
                                <img src="<?= e(image_url($news['cover_image'], 'news')) ?>" alt="" class="w-40 h-24 object-cover rounded-lg" style="border: 1px solid var(--border);">
                            </div>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label class="form-label">Add inline images</label>
                        <input type="file" name="images[]" multiple accept="image/*" class="form-input">
                    </div>

                    <div class="flex gap-3 pt-3">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i data-lucide="check" class="w-4 h-4"></i> <?= $isEdit ? 'Save changes' : 'Publish' ?>
                        </button>
                        <a href="<?= url('/admin/news') ?>" class="btn btn-ghost btn-lg">Cancel</a>
                    </div>
                </form>
            </div>

            <?php if ($isEdit && !empty($images)): ?>
                <div class="card" data-aos="fade-up">
                    <h2 class="font-display font-bold text-xl mb-4"><?= count($images) ?> additional image<?= count($images) === 1 ? '' : 's' ?></h2>
                    <div class="grid grid-cols-3 sm:grid-cols-4 gap-3">
                        <?php foreach ($images as $img): ?>
                            <div class="relative group">
                                <div class="aspect-square overflow-hidden rounded-lg">
                                    <img src="<?= e(image_url($img['new_all_images'], 'news')) ?>" alt="" loading="lazy" class="w-full h-full object-cover">
                                </div>
                                <form action="<?= url('/admin/news/image/' . $img['news_img_id'] . '/delete') ?>" method="POST"
                                      onsubmit="return confirm('Remove this image?')"
                                      class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="theme-toggle" style="background: rgba(224,79,95,.9); color: white; border: none;">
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
