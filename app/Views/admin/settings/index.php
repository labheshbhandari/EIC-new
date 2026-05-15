<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-12">
    <div class="container-eic grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-3"><?php require __DIR__ . '/../partials/sidebar.php'; ?></div>

        <div class="lg:col-span-9 space-y-6">
            <div data-aos="fade-up">
                <h1 class="font-display font-extrabold text-3xl">Site Settings</h1>
                <p style="color: var(--text-soft);">Site-wide configuration values.</p>
            </div>

            <div class="card" data-aos="fade-up">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left border-b" style="border-color: var(--border); color: var(--text-muted);">
                            <th class="py-3 pr-3">Key</th>
                            <th class="py-3 pr-3">Value</th>
                            <th class="py-3 pr-3 hidden md:table-cell">Description</th>
                            <th class="py-3 hidden md:table-cell">Updated</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($settings as $s): ?>
                            <tr class="border-b" style="border-color: var(--border);">
                                <td class="py-3 pr-3 font-mono text-xs"><?= e($s['setting_key']) ?></td>
                                <td class="py-3 pr-3 font-semibold"><?= e($s['setting_value']) ?></td>
                                <td class="py-3 pr-3 hidden md:table-cell" style="color: var(--text-soft);"><?= e($s['description']) ?></td>
                                <td class="py-3 hidden md:table-cell text-xs" style="color: var(--text-muted);"><?= e(format_date($s['updated_at'], 'd M Y')) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
