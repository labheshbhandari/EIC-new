<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-20">
    <div class="container-eic max-w-4xl">
        <a href="<?= url('/events') ?>" class="inline-flex items-center gap-2 text-sm font-semibold mb-6" style="color: var(--accent);" data-aos="fade-right">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> All events
        </a>

        <div class="card overflow-hidden" data-aos="fade-up">
            <div class="aspect-[16/8] -mx-6 -mt-6 mb-6 overflow-hidden">
                <img src="<?= e(image_url($event['event_image'] ?? '', 'event')) ?>" alt="" class="w-full h-full object-cover">
            </div>

            <div class="flex flex-wrap items-center gap-3 mb-5">
                <span class="pill"><i data-lucide="map-pin" class="w-3 h-3"></i> <?= e($event['event_port'] ?: 'India') ?></span>
                <span class="pill pill-amber"><i data-lucide="calendar" class="w-3 h-3"></i> <?= e(format_date($event['date_of_event'] ?: $event['event_date'])) ?></span>
                <?php if (!empty($event['event_time'])): ?>
                    <span class="pill pill-neutral"><i data-lucide="clock" class="w-3 h-3"></i> <?= e($event['event_time']) ?></span>
                <?php endif; ?>
            </div>

            <h1 class="font-display font-extrabold leading-tight mb-4" style="font-size: clamp(2rem, 4vw, 3rem);"><?= e($event['event_name']) ?></h1>

            <?php if (!empty($event['event_venue'])): ?>
                <div class="mb-4">
                    <h3 class="font-display font-semibold text-sm uppercase tracking-wider mb-1" style="color: var(--text-soft);">Venue</h3>
                    <p style="color: var(--text);"><?= e($event['event_venue']) ?></p>
                </div>
            <?php endif; ?>

            <?php if (!empty($event['event_address'])): ?>
                <div class="mb-4">
                    <h3 class="font-display font-semibold text-sm uppercase tracking-wider mb-1" style="color: var(--text-soft);">Address</h3>
                    <p style="color: var(--text-soft); white-space: pre-line;"><?= e($event['event_address']) ?></p>
                </div>
            <?php endif; ?>

            <?php if (!empty($event['description'])): ?>
                <div class="mb-6">
                    <h3 class="font-display font-semibold text-sm uppercase tracking-wider mb-1" style="color: var(--text-soft);">About</h3>
                    <p style="color: var(--text-soft); white-space: pre-line;"><?= e($event['description']) ?></p>
                </div>
            <?php endif; ?>

            <div class="flex gap-3 flex-wrap">
                <?php if (!empty($gallery)): ?>
                    <a href="<?= url('/gallery/' . $gallery['gallery_id']) ?>" class="btn btn-primary">
                        <i data-lucide="images" class="w-4 h-4"></i> View Gallery
                    </a>
                <?php endif; ?>
                <a href="<?= url('/contact') ?>" class="btn btn-ghost"><i data-lucide="mail" class="w-4 h-4"></i> Get in touch</a>
                <a href="<?= url('/events') ?>" class="btn btn-ghost">More events</a>
            </div>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
