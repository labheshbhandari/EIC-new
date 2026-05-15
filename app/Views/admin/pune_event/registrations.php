<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-12">
    <div class="container-eic grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-3"><?php require __DIR__ . '/../partials/sidebar.php'; ?></div>

        <div class="lg:col-span-9 space-y-6">
            <a href="<?= url('/admin/pune-event') ?>" class="inline-flex items-center gap-2 text-sm font-semibold" style="color: var(--accent);">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to Pune Event
            </a>

            <div data-aos="fade-up">
                <h1 class="font-display font-extrabold text-3xl"><?= e($heading) ?></h1>
                <p style="color: var(--text-soft);"><?= number_format(count($rows)) ?> records</p>
            </div>

            <form method="GET" class="card" data-aos="fade-up">
                <div class="flex gap-3 flex-wrap items-end">
                    <div class="flex-1 min-w-[200px]">
                        <label class="form-label">Search</label>
                        <input type="text" name="q" value="<?= e($q) ?>" placeholder="Name, email, mobile, reg ID, company…" class="form-input">
                    </div>
                    <button type="submit" class="btn btn-primary"><i data-lucide="search" class="w-4 h-4"></i> Search</button>
                    <a href="<?= url(current_url()) ?>" class="btn btn-ghost">Reset</a>
                </div>
            </form>

            <div class="card overflow-x-auto" data-aos="fade-up">
                <?php if (empty($rows)): ?>
                    <p class="text-center py-10" style="color: var(--text-soft);">No records.</p>
                <?php else: ?>
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left border-b" style="border-color: var(--border); color: var(--text-muted);">
                                <th class="py-3 pr-3">Reg ID</th>
                                <th class="py-3 pr-3">Name</th>
                                <th class="py-3 pr-3 hidden md:table-cell">Contact</th>
                                <th class="py-3 pr-3 hidden lg:table-cell">Company / Sector</th>
                                <?php if ($type === 'dinner'): ?>
                                    <th class="py-3 pr-3">Amount</th>
                                <?php endif; ?>
                                <th class="py-3 pr-3">Attendance</th>
                                <th class="py-3 hidden lg:table-cell">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $r): ?>
                                <tr class="border-b" style="border-color: var(--border);">
                                    <td class="py-3 pr-3 font-mono text-xs" style="color: var(--accent);"><?= e($r['reg_no']) ?></td>
                                    <td class="py-3 pr-3 font-semibold"><?= e($r['name']) ?></td>
                                    <td class="py-3 pr-3 hidden md:table-cell">
                                        <div class="text-xs"><?= e($r['email']) ?></div>
                                        <div class="text-xs" style="color: var(--text-muted);"><?= e($r['mobile']) ?></div>
                                    </td>
                                    <td class="py-3 pr-3 hidden lg:table-cell">
                                        <div class="text-xs"><?= e($r['company'] ?: '—') ?></div>
                                        <div class="text-xs truncate max-w-[200px]" style="color: var(--text-muted);"><?= e($r['category']) ?></div>
                                    </td>
                                    <?php if ($type === 'dinner'): ?>
                                        <td class="py-3 pr-3 font-semibold">₹<?= number_format((int) ($r['amount_paid'] ?? 0)) ?></td>
                                    <?php endif; ?>
                                    <td class="py-3 pr-3">
                                        <?php if ((int) ($r['attendance'] ?? 0) === 1): ?>
                                            <span class="pill" style="font-size: .7rem;">✓ Present</span>
                                        <?php else: ?>
                                            <span class="pill pill-neutral" style="font-size: .7rem;">Absent</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3 hidden lg:table-cell text-xs" style="color: var(--text-muted);">
                                        <?= e(format_date($r['date'], 'd M Y')) ?>
                                    </td>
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
