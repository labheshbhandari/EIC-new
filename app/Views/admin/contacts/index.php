<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-12">
    <div class="container-eic grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-3"><?php require __DIR__ . '/../partials/sidebar.php'; ?></div>

        <div class="lg:col-span-9 space-y-6">
            <div data-aos="fade-up">
                <h1 class="font-display font-extrabold text-3xl">Contact Enquiries</h1>
                <p style="color: var(--text-soft);"><?= number_format($total) ?> total messages</p>
            </div>

            <form method="GET" class="card" data-aos="fade-up">
                <div class="grid sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label class="form-label">Search</label>
                        <input type="text" name="q" value="<?= e($q) ?>" placeholder="Name, email, subject…" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Filter</label>
                        <select name="filter" class="form-select">
                            <option value="all"    <?= $filter === 'all'    ? 'selected' : '' ?>>All (excl. spam)</option>
                            <option value="unread" <?= $filter === 'unread' ? 'selected' : '' ?>>Unread</option>
                            <option value="spam"   <?= $filter === 'spam'   ? 'selected' : '' ?>>Spam</option>
                        </select>
                    </div>
                </div>
                <div class="mt-4"><button class="btn btn-primary" type="submit"><i data-lucide="filter" class="w-4 h-4"></i> Apply</button></div>
            </form>

            <div class="space-y-3" data-aos="fade-up">
                <?php if (empty($rows)): ?>
                    <div class="card text-center py-12">
                        <p style="color: var(--text-soft);">No enquiries match your filter.</p>
                    </div>
                <?php else: foreach ($rows as $r): ?>
                    <div class="card">
                        <div class="flex items-start justify-between gap-3 flex-wrap mb-2">
                            <div>
                                <div class="font-display font-bold text-lg"><?= e($r['contact_name']) ?></div>
                                <a href="mailto:<?= e($r['contact_email']) ?>" class="text-sm" style="color: var(--accent);"><?= e($r['contact_email']) ?></a>
                            </div>
                            <div class="text-xs" style="color: var(--text-muted);"><?= e(format_date($r['created_on'], 'd M Y · H:i')) ?></div>
                        </div>
                        <div class="text-sm font-semibold mb-2" style="color: var(--text);"><?= e($r['contact_subject']) ?></div>
                        <p class="text-sm leading-relaxed" style="color: var(--text-soft);"><?= e(str_excerpt($r['contact_message'], 400)) ?></p>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
