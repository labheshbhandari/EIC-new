<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-12">
    <div class="container-eic grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-3"><?php require __DIR__ . '/../partials/sidebar.php'; ?></div>

        <div class="lg:col-span-9 space-y-6">
            <div data-aos="fade-up">
                <h1 class="font-display font-extrabold text-3xl">Stall Bookings</h1>
                <p style="color: var(--text-soft);"><?= number_format(count($rows)) ?> bookings on record</p>
            </div>

            <div class="card overflow-x-auto" data-aos="fade-up">
                <?php if (empty($rows)): ?>
                    <p class="text-center py-12" style="color: var(--text-soft);">No bookings yet.</p>
                <?php else: ?>
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left border-b" style="border-color: var(--border); color: var(--text-muted);">
                                <th class="py-3 pr-3">Company</th>
                                <th class="py-3 pr-3">Contact</th>
                                <th class="py-3 pr-3 hidden md:table-cell">Industry</th>
                                <th class="py-3 pr-3 hidden md:table-cell">City</th>
                                <th class="py-3 pr-3">Status</th>
                                <th class="py-3 hidden lg:table-cell">Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $r): ?>
                                <tr class="border-b" style="border-color: var(--border);">
                                    <td class="py-3 pr-3 font-semibold"><?= e($r['company_name']) ?></td>
                                    <td class="py-3 pr-3">
                                        <div><?= e($r['contact_person']) ?></div>
                                        <div class="text-xs" style="color: var(--text-muted);"><?= e($r['email']) ?> · <?= e($r['mobile']) ?></div>
                                    </td>
                                    <td class="py-3 pr-3 hidden md:table-cell"><?= e($r['industry_type']) ?></td>
                                    <td class="py-3 pr-3 hidden md:table-cell"><?= e($r['city']) ?></td>
                                    <td class="py-3 pr-3">
                                        <?php
                                        $status = $r['payment_status'] ?? 'pending';
                                        $cls = $status === 'paid' ? '' : ($status === 'failed' ? 'pill-amber' : 'pill-neutral');
                                        ?>
                                        <span class="pill <?= $cls ?>" style="font-size: .7rem;"><?= e(ucfirst($status)) ?></span>
                                    </td>
                                    <td class="py-3 hidden lg:table-cell text-xs" style="color: var(--text-muted);"><?= e(format_date($r['created_at'], 'd M Y')) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
