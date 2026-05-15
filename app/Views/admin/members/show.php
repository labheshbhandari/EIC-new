<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-12">
    <div class="container-eic grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-3"><?php require __DIR__ . '/../partials/sidebar.php'; ?></div>

        <div class="lg:col-span-9 space-y-6">
            <a href="<?= url('/admin/members') ?>" class="inline-flex items-center gap-2 text-sm font-semibold" style="color: var(--accent);">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to members
            </a>

            <div class="card" data-aos="fade-up">
                <div class="flex items-center gap-4 mb-6 pb-6 border-b" style="border-color: var(--border);">
                    <div class="w-16 h-16 rounded-2xl flex items-center justify-center font-bold text-xl"
                         style="background: linear-gradient(135deg, var(--accent), var(--highlight)); color: white;">
                        <?= initials($member['f_name'] . ' ' . $member['l_name']) ?>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h1 class="font-display font-extrabold text-2xl"><?= e($member['f_name'] . ' ' . $member['m_name'] . ' ' . $member['l_name']) ?></h1>
                        <div class="text-sm" style="color: var(--text-soft);"><?= e($member['eximid']) ?> · <?= e($member['c_name']) ?></div>
                    </div>
                    <span class="pill <?= (int) $member['status'] === 1 ? '' : 'pill-amber' ?>"><?= (int) $member['status'] === 1 ? 'Active' : 'Pending' ?></span>
                </div>

                <div class="grid sm:grid-cols-2 gap-5 text-sm">
                    <?php
                    $fields = [
                        'Personal email'  => $member['p_email'],
                        'Company email'   => $member['c_email'],
                        'Personal mobile' => $member['pmobile'],
                        'Company mobile'  => $member['cmobile'],
                        'City / Port'     => $member['city_port'],
                        'Date of birth'   => $member['dob'],
                        'Work type'       => $member['work_type'],
                        'Specifics'       => $member['p_specify'],
                        'Joined'          => format_date($member['created_at'], 'd M Y'),
                        'Last login'      => format_date($member['last_login_at'] ?? null, 'd M Y H:i'),
                    ];
                    foreach ($fields as $k => $v): ?>
                        <div>
                            <div class="text-xs uppercase tracking-wider font-semibold" style="color: var(--text-muted);"><?= e($k) ?></div>
                            <div class="mt-1" style="color: var(--text);"><?= e($v ?: '—') ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="mt-5 pt-5 border-t" style="border-color: var(--border);">
                    <div class="text-xs uppercase tracking-wider font-semibold mb-2" style="color: var(--text-muted);">Address</div>
                    <p style="color: var(--text); white-space: pre-line;"><?= e($member['address']) ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
