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
            </div>

            <!-- Stat row -->
            <div class="grid sm:grid-cols-3 gap-4">
                <div class="card" data-aos="fade-up"><div class="text-xs uppercase tracking-wider font-semibold" style="color: var(--text-muted);">Total Registered</div><div class="text-3xl font-display font-extrabold mt-1"><?= number_format($stats['total']) ?></div></div>
                <div class="card" data-aos="fade-up" data-aos-delay="80"><div class="text-xs uppercase tracking-wider font-semibold" style="color: var(--text-muted);">Checked In</div><div class="text-3xl font-display font-extrabold mt-1" style="color: var(--accent);"><?= number_format($stats['present']) ?></div></div>
                <div class="card" data-aos="fade-up" data-aos-delay="160"><div class="text-xs uppercase tracking-wider font-semibold" style="color: var(--text-muted);">Yet to arrive</div><div class="text-3xl font-display font-extrabold mt-1" style="color: var(--highlight);"><?= number_format($stats['absent']) ?></div></div>
            </div>

            <div class="card" data-aos="fade-up">
                <div class="flex items-center justify-between flex-wrap gap-3 mb-4">
                    <h2 class="font-display font-bold text-xl">Attendee list</h2>
                    <div class="text-xs" style="color: var(--text-muted);">
                        <i data-lucide="info" class="w-3.5 h-3.5 inline"></i>
                        Mark attendance by scanning the QR with any phone — opens <code style="color: var(--accent);">/mark-attendance/{regNo}</code>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left border-b" style="border-color: var(--border); color: var(--text-muted);">
                                <th class="py-3 pr-3">Status</th>
                                <th class="py-3 pr-3">Reg ID</th>
                                <th class="py-3 pr-3">Name</th>
                                <th class="py-3 pr-3 hidden md:table-cell">Email</th>
                                <th class="py-3 pr-3 hidden lg:table-cell">Mobile</th>
                                <th class="py-3 hidden lg:table-cell">Date Registered</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($rows)): ?>
                                <tr><td colspan="6" class="text-center py-10" style="color: var(--text-soft);">No registrations.</td></tr>
                            <?php else: foreach ($rows as $r): ?>
                                <tr class="border-b" style="border-color: var(--border);">
                                    <td class="py-3 pr-3">
                                        <?php if ((int) $r['attendance'] === 1): ?>
                                            <span class="pill" style="font-size: .7rem;">✓ Present</span>
                                        <?php else: ?>
                                            <span class="pill pill-neutral" style="font-size: .7rem;">Absent</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3 pr-3 font-mono text-xs" style="color: var(--accent);"><?= e($r['reg_no']) ?></td>
                                    <td class="py-3 pr-3 font-semibold"><?= e($r['name']) ?></td>
                                    <td class="py-3 pr-3 hidden md:table-cell text-xs"><?= e($r['email']) ?></td>
                                    <td class="py-3 pr-3 hidden lg:table-cell text-xs"><?= e($r['mobile']) ?></td>
                                    <td class="py-3 hidden lg:table-cell text-xs" style="color: var(--text-muted);"><?= e(format_date($r['date'], 'd M Y')) ?></td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
