<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-12">
    <div class="container-eic grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-3"><?php require __DIR__ . '/../partials/sidebar.php'; ?></div>

        <div class="lg:col-span-9 space-y-6">
            <div class="flex items-end justify-between flex-wrap gap-3" data-aos="fade-up">
                <div>
                    <h1 class="font-display font-extrabold text-3xl">Past Events</h1>
                    <p style="color: var(--text-soft);"><?= number_format(count($rows)) ?> events on record</p>
                </div>
                <a href="<?= url('/admin/events/create') ?>" class="btn btn-primary">
                    <i data-lucide="plus" class="w-4 h-4"></i> Add Event
                </a>
            </div>

            <?php if (empty($rows)): ?>
                <div class="card text-center py-12">
                    <p style="color: var(--text-soft);">No events yet. Click <strong>Add Event</strong> to create your first one.</p>
                </div>
            <?php else: ?>
                <div class="grid sm:grid-cols-2 gap-4" data-aos="fade-up">
                    <?php foreach ($rows as $r): ?>
                        <div class="card flex gap-4">
                            <div class="w-20 h-20 rounded-xl flex-shrink-0 overflow-hidden">
                                <img src="<?= e(image_url($r['event_image'] ?? '', 'event')) ?>" alt="" class="w-full h-full object-cover">
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-xs font-semibold uppercase tracking-wider mb-1" style="color: var(--accent);">
                                    <?= e(format_date($r['date_of_event'] ?: $r['event_date'])) ?> · <?= e($r['event_port'] ?: 'India') ?>
                                </div>
                                <div class="font-display font-bold truncate"><?= e($r['event_name']) ?></div>
                                <div class="text-xs mt-1 truncate" style="color: var(--text-muted);"><?= e($r['event_venue']) ?></div>
                                <div class="mt-3 flex items-center gap-2 flex-wrap">
                                    <a href="<?= url('/admin/events/' . $r['event_id'] . '/edit') ?>" class="btn btn-ghost btn-sm">
                                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i> Edit
                                    </a>
                                    <?php if ($r['_gallery_id']): ?>
                                        <a href="<?= url('/admin/gallery/' . $r['_gallery_id'] . '/edit') ?>" class="btn btn-ghost btn-sm">
                                            <i data-lucide="images" class="w-3.5 h-3.5"></i> Gallery
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= url('/admin/gallery/create?event_id=' . $r['event_id']) ?>" class="btn btn-ghost btn-sm">
                                            <i data-lucide="image-plus" class="w-3.5 h-3.5"></i> Add Gallery
                                        </a>
                                    <?php endif; ?>
                                    <form action="<?= url('/admin/events/' . $r['event_id'] . '/delete') ?>" method="POST"
                                          onsubmit="return confirm('Delete this event? This cannot be undone.')" class="inline">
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
