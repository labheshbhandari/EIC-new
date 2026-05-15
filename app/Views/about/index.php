<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<!-- HERO -->
<section class="section pt-20" style="background: var(--gradient-hero); position: relative; overflow: hidden;">
    <div class="hero-blob blob-1"></div>
    <div class="container-eic relative z-10">
        <div class="max-w-3xl" data-aos="fade-up">
            <span class="pill mb-4">About us</span>
            <h1 class="font-display font-extrabold leading-tight" style="font-size: clamp(2.25rem, 5vw, 4rem); color: var(--text);">
                Bringing India's <span class="text-gradient">EXIM community</span> closer, one meetup at a time.
            </h1>
            <p class="mt-6 text-lg" style="color: var(--text-soft);">
                Since 2018, Exim Integrated Club has been a trusted platform for export-import, shipping, freight, customs and logistics professionals to network, learn, and grow together — across every major Indian port and trade hub.
            </p>
        </div>
    </div>
</section>

<!-- MISSION / VISION -->
<section class="section">
    <div class="container-eic grid lg:grid-cols-3 gap-6">
        <div class="card lg:col-span-2" data-aos="fade-up">
            <div class="card-icon"><i data-lucide="target" class="w-5 h-5"></i></div>
            <h2 class="font-display font-bold text-2xl mb-3">Our mission</h2>
            <p class="leading-relaxed" style="color: var(--text-soft);">
                To create the most trusted nationwide network for export-import practitioners — where knowledge moves as freely as cargo. We bring together shipping lines, freight forwarders, custom-clearance agents, ICDs, CFS operators, NVOCC, port officials, and trade-policy experts in a single inclusive community.
            </p>
            <p class="leading-relaxed mt-3" style="color: var(--text-soft);">
                Our regional Get-Togethers, exhibitions, training programs, and member directory exist to help you do business better, faster, and with confidence.
            </p>
        </div>

        <div class="card" data-aos="fade-up" data-aos-delay="100">
            <div class="card-icon" style="color: var(--highlight);"><i data-lucide="eye" class="w-5 h-5"></i></div>
            <h2 class="font-display font-bold text-2xl mb-3">Our vision</h2>
            <p class="leading-relaxed" style="color: var(--text-soft);">
                A unified Indian EXIM community where every professional — from a freelance CHA to a multinational logistics CEO — has equal voice, access, and opportunity.
            </p>
        </div>
    </div>
</section>

<!-- VALUES -->
<section class="section" style="background: var(--bg-soft);">
    <div class="container-eic">
        <div class="text-center max-w-2xl mx-auto mb-12" data-aos="fade-up">
            <span class="pill mb-3">What we stand for</span>
            <h2 class="font-display font-bold text-3xl sm:text-4xl">Six values that guide everything we do</h2>
        </div>
        <?php
        $values = [
            ['icon' => 'shield-check',   'title' => 'Integrity',  'desc' => 'Verified members, honest interactions, no shortcuts.'],
            ['icon' => 'users',          'title' => 'Community',  'desc' => 'Industry first. We grow when our members grow.'],
            ['icon' => 'lightbulb',      'title' => 'Knowledge',  'desc' => 'Shared expertise compounds — we make sharing easy.'],
            ['icon' => 'sparkles',       'title' => 'Innovation', 'desc' => 'Modern tools and ideas for an old industry.'],
            ['icon' => 'handshake',      'title' => 'Partnership','desc' => 'Win-win relationships, not transactions.'],
            ['icon' => 'globe',          'title' => 'Accessibility','desc' => 'Pan-India reach, free to join, easy to engage.'],
        ];
        foreach ($values as $i => $v): ?>
        <?php endforeach; ?>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($values as $i => $v): ?>
                <div class="card" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 100 ?>">
                    <div class="card-icon"><i data-lucide="<?= e($v['icon']) ?>" class="w-5 h-5"></i></div>
                    <h3 class="font-display font-bold text-lg mb-2"><?= e($v['title']) ?></h3>
                    <p class="text-sm leading-relaxed" style="color: var(--text-soft);"><?= e($v['desc']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- WHAT YOU GET -->
<section class="section">
    <div class="container-eic grid lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-5" data-aos="fade-right">
            <span class="pill pill-amber mb-3">Member benefits</span>
            <h2 class="font-display font-bold text-3xl sm:text-4xl mb-5">A practical toolkit for trade professionals.</h2>
            <p class="text-base mb-6" style="color: var(--text-soft);">
                Membership gives you access to events, the verified directory, training, certifications, our talent pool, and a peer network you can actually pick up the phone and call.
            </p>
            <a href="<?= url('/register') ?>" class="btn btn-primary">Become a member <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
        </div>

        <div class="lg:col-span-7 grid sm:grid-cols-2 gap-4">
            <?php
            $benefits = [
                ['icon' => 'calendar', 'title' => 'Quarterly Get-Togethers'],
                ['icon' => 'book-open', 'title' => 'Hazmat Certification'],
                ['icon' => 'mail', 'title' => 'Industry newsletter'],
                ['icon' => 'briefcase', 'title' => 'Job board access'],
                ['icon' => 'award', 'title' => 'Recognition & awards'],
                ['icon' => 'message-circle', 'title' => 'Direct member chat'],
            ];
            foreach ($benefits as $i => $b): ?>
                <div class="surface-2 p-5 flex items-center gap-3" data-aos="fade-up" data-aos-delay="<?= $i * 60 ?>">
                    <span class="card-icon !mb-0 !w-10 !h-10"><i data-lucide="<?= e($b['icon']) ?>" class="w-4 h-4"></i></span>
                    <span class="font-semibold" style="color: var(--text);"><?= e($b['title']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- COUNTING IN -->
<section class="section" style="background: var(--bg-soft);">
    <div class="container-eic text-center" data-aos="zoom-in">
        <div class="stat-number" data-counter="<?= (int) $memberCount ?>" data-suffix="+">0</div>
        <div class="font-display font-bold text-2xl mt-4">Members and counting</div>
        <p class="mt-3 max-w-xl mx-auto" style="color: var(--text-soft);">From customs brokers to NVOCC operators — every part of the trade ecosystem is here.</p>
        <div class="mt-8"><a href="<?= url('/register') ?>" class="btn btn-accent btn-lg">Join us <i data-lucide="arrow-right" class="w-4 h-4"></i></a></div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
