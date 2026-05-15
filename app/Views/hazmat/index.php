<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-20" style="background: var(--gradient-hero); position: relative; overflow: hidden;">
    <div class="hero-blob blob-2"></div>
    <div class="container-eic relative z-10">
        <div class="max-w-3xl" data-aos="fade-up">
            <span class="pill mb-4">Training &amp; Certification</span>
            <h1 class="font-display font-extrabold leading-tight" style="font-size: clamp(2.25rem, 5vw, 4rem); color: var(--text);">
                Hazmat handling <span class="text-gradient">certification</span>.
            </h1>
            <p class="mt-6 text-lg" style="color: var(--text-soft);">
                Our Hazmat workshop trains shipping, freight, and customs professionals to safely handle dangerous goods in compliance with IMDG, IATA-DGR and CFR norms. Practical, instructor-led, certificate-issued.
            </p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-eic grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-7" data-aos="fade-up">
            <div class="card">
                <h2 class="font-display font-bold text-2xl mb-6">Express your interest</h2>
                <p class="text-sm mb-6" style="color: var(--text-soft);">Drop your details and we'll send you the next training schedule and pricing.</p>
                <form action="<?= url('/hazmat') ?>" method="POST" class="space-y-5" data-eic-form>
                    <?= csrf_field() ?>
                    <div class="grid sm:grid-cols-2 gap-5">
                        <div>
                            <label class="form-label">First name *</label>
                            <input type="text" name="f_name" required class="form-input <?= error_for('f_name') ? 'is-invalid' : '' ?>" value="<?= old('f_name') ?>" maxlength="30">
                        </div>
                        <div>
                            <label class="form-label">Last name *</label>
                            <input type="text" name="l_name" required class="form-input <?= error_for('l_name') ? 'is-invalid' : '' ?>" value="<?= old('l_name') ?>" maxlength="30">
                        </div>
                    </div>
                    <div class="grid sm:grid-cols-2 gap-5">
                        <div>
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" required class="form-input <?= error_for('email') ? 'is-invalid' : '' ?>" value="<?= old('email') ?>" maxlength="30">
                        </div>
                        <div>
                            <label class="form-label">Mobile *</label>
                            <input type="tel" name="mobile" required class="form-input <?= error_for('mobile') ? 'is-invalid' : '' ?>" value="<?= old('mobile') ?>" maxlength="20">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-full">Send enquiry <i data-lucide="arrow-right" class="w-4 h-4"></i></button>
                </form>
            </div>
        </div>

        <aside class="lg:col-span-5 space-y-4" data-aos="fade-up" data-aos-delay="100">
            <?php
            $points = [
                ['icon' => 'shield-check', 'title' => 'IMDG / IATA / CFR compliant'],
                ['icon' => 'user-check',    'title' => 'Industry-veteran trainers'],
                ['icon' => 'badge-check',   'title' => 'Certificate on completion'],
                ['icon' => 'briefcase',     'title' => 'Practical real-world cases'],
            ];
            foreach ($points as $i => $p): ?>
                <div class="card" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
                    <div class="flex items-center gap-4">
                        <span class="card-icon !mb-0"><i data-lucide="<?= e($p['icon']) ?>" class="w-5 h-5"></i></span>
                        <div class="font-display font-bold"><?= e($p['title']) ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </aside>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
