<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-12">
    <div class="container-eic grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-3"><?php require __DIR__ . '/../partials/sidebar.php'; ?></div>

        <div class="lg:col-span-9 space-y-6">
            <div data-aos="fade-up">
                <h1 class="font-display font-extrabold text-3xl">Members</h1>
                <p style="color: var(--text-soft);"><?= number_format($total) ?> total · search and filter the directory</p>
            </div>

            <!-- Filters -->
            <form method="GET" class="card" data-aos="fade-up">
                <div class="grid sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label class="form-label">Search</label>
                        <input type="text" name="q" value="<?= e($q) ?>" placeholder="Name, email, mobile, company, EIC ID…" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="" <?= $status === '' ? 'selected' : '' ?>>All</option>
                            <option value="1" <?= $status === '1' ? 'selected' : '' ?>>Active</option>
                            <option value="0" <?= $status === '0' ? 'selected' : '' ?>>Pending</option>
                        </select>
                    </div>
                </div>
                <div class="mt-4 flex gap-3">
                    <button type="submit" class="btn btn-primary"><i data-lucide="search" class="w-4 h-4"></i> Search</button>
                    <a href="<?= url('/admin/members') ?>" class="btn btn-ghost">Reset</a>
                </div>
            </form>

            <!-- Table -->
            <div class="card overflow-x-auto" data-aos="fade-up">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left border-b" style="border-color: var(--border); color: var(--text-muted);">
                            <th class="py-3 pr-3">EIC ID</th>
                            <th class="py-3 pr-3">Name</th>
                            <th class="py-3 pr-3">Company</th>
                            <th class="py-3 pr-3 hidden md:table-cell">City</th>
                            <th class="py-3 pr-3 hidden lg:table-cell">Email</th>
                            <th class="py-3 pr-3 hidden lg:table-cell">Mobile</th>
                            <th class="py-3 pr-3">Status</th>
                            <th class="py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($members)): ?>
                            <tr><td colspan="8" class="text-center py-10" style="color: var(--text-soft);">No members found.</td></tr>
                        <?php else: foreach ($members as $m): ?>
                            <tr class="border-b transition" style="border-color: var(--border);">
                                <td class="py-3 pr-3 font-mono text-xs"><?= e($m['eximid']) ?></td>
                                <td class="py-3 pr-3 font-semibold"><?= e($m['f_name'] . ' ' . $m['l_name']) ?></td>
                                <td class="py-3 pr-3 max-w-[200px] truncate"><?= e($m['c_name']) ?></td>
                                <td class="py-3 pr-3 hidden md:table-cell"><?= e($m['city_port']) ?></td>
                                <td class="py-3 pr-3 hidden lg:table-cell max-w-[180px] truncate"><?= e($m['p_email']) ?></td>
                                <td class="py-3 pr-3 hidden lg:table-cell"><?= e($m['pmobile']) ?></td>
                                <td class="py-3 pr-3">
                                    <?php if ((int) $m['status'] === 1): ?>
                                        <span class="pill" style="font-size: .7rem;">Active</span>
                                    <?php else: ?>
                                        <span class="pill pill-amber" style="font-size: .7rem;">Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3">
                                    <a href="<?= url('/admin/members/' . $m['id']) ?>" class="btn btn-ghost btn-sm">
                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>

                <?php
                $totalPages = max(1, (int) ceil($total / $per));
                if ($totalPages > 1):
                    $prevPage = max(1, $page - 1);
                    $nextPage = min($totalPages, $page + 1);
                    $base = '/admin/members?' . http_build_query(array_filter(['q' => $q, 'status' => $status]));
                ?>
                    <div class="mt-5 flex items-center justify-between">
                        <div class="text-sm" style="color: var(--text-muted);">Page <?= $page ?> of <?= $totalPages ?></div>
                        <div class="flex gap-2">
                            <a href="<?= url($base . '&page=' . $prevPage) ?>" class="btn btn-ghost btn-sm <?= $page === 1 ? 'opacity-50 pointer-events-none' : '' ?>"><i data-lucide="chevron-left" class="w-4 h-4"></i></a>
                            <a href="<?= url($base . '&page=' . $nextPage) ?>" class="btn btn-ghost btn-sm <?= $page === $totalPages ? 'opacity-50 pointer-events-none' : '' ?>"><i data-lucide="chevron-right" class="w-4 h-4"></i></a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
