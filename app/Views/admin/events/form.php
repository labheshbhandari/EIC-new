<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<?php $isEdit = $event !== null; $action = $isEdit ? url('/admin/events/' . $event['event_id'] . '/update') : url('/admin/events/store'); ?>

<section class="section pt-12">
    <div class="container-eic grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-3"><?php require __DIR__ . '/../partials/sidebar.php'; ?></div>

        <div class="lg:col-span-9 space-y-6">
            <a href="<?= url('/admin/events') ?>" class="inline-flex items-center gap-2 text-sm font-semibold" style="color: var(--accent);">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to events
            </a>

            <h1 class="font-display font-extrabold text-3xl"><?= $isEdit ? 'Edit Event' : 'Add Event' ?></h1>

            <div class="card" data-aos="fade-up">
                <form action="<?= e($action) ?>" method="POST" enctype="multipart/form-data" class="space-y-5" data-eic-form>
                    <?= csrf_field() ?>

                    <div>
                        <label class="form-label">Event name *</label>
                        <input type="text" name="event_name" required class="form-input <?= error_for('event_name') ? 'is-invalid' : '' ?>"
                               value="<?= e(old('event_name', $event['event_name'] ?? '')) ?>" maxlength="100">
                        <?php if ($e = error_for('event_name')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                    </div>

                    <div class="grid sm:grid-cols-3 gap-5">
                        <div>
                            <label class="form-label">City / Port</label>
                            <input type="text" name="event_port" class="form-input"
                                   value="<?= e(old('event_port', $event['event_port'] ?? '')) ?>" maxlength="50" placeholder="e.g. PUNE">
                        </div>
                        <div>
                            <label class="form-label">Event date *</label>
                            <input type="date" name="date_of_event" required class="form-input <?= error_for('date_of_event') ? 'is-invalid' : '' ?>"
                                   value="<?= e(old('date_of_event', $event['date_of_event'] ?? $event['event_date_real'] ?? '')) ?>">
                            <?php if ($e = error_for('date_of_event')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                        </div>
                        <div>
                            <label class="form-label">Time</label>
                            <input type="text" name="event_time" class="form-input"
                                   value="<?= e(old('event_time', $event['event_time'] ?? '')) ?>" maxlength="30" placeholder="e.g. 6:00 PM onwards">
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Venue</label>
                        <input type="text" name="event_venue" class="form-input"
                               value="<?= e(old('event_venue', $event['event_venue'] ?? '')) ?>" maxlength="180" placeholder="e.g. Hotel Conrad, Pune">
                    </div>

                    <div>
                        <label class="form-label">Address</label>
                        <textarea name="event_address" rows="2" class="form-textarea" maxlength="5000"><?= e(old('event_address', $event['event_address'] ?? '')) ?></textarea>
                    </div>

                    <div>
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="4" class="form-textarea" maxlength="5000" placeholder="A short summary of the event"><?= e(old('description', $event['description'] ?? '')) ?></textarea>
                    </div>

                    <div>
                        <label class="form-label">Cover image <?= $isEdit ? '(leave empty to keep existing)' : '' ?></label>
                        <input type="file" name="event_image" accept="image/*" class="form-input">
                        <?php if ($isEdit && !empty($event['event_image'])): ?>
                            <div class="mt-3">
                                <img src="<?= e(image_url($event['event_image'], 'event')) ?>" alt="" class="w-32 h-32 object-cover rounded-lg" style="border: 1px solid var(--border);">
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="flex gap-3 pt-3">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i data-lucide="check" class="w-4 h-4"></i> <?= $isEdit ? 'Save changes' : 'Add Event' ?>
                        </button>
                        <a href="<?= url('/admin/events') ?>" class="btn btn-ghost btn-lg">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
