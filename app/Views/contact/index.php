<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-20" style="background: var(--gradient-hero); position: relative; overflow: hidden;">
    <div class="hero-blob blob-2"></div>
    <div class="container-eic relative z-10">
        <div class="max-w-3xl" data-aos="fade-up">
            <span class="pill mb-4">Get in touch</span>
            <h1 class="font-display font-extrabold leading-tight" style="font-size: clamp(2.25rem, 5vw, 3.75rem); color: var(--text);">
                Have a question? <span class="text-gradient">We'd love to hear from you.</span>
            </h1>
            <p class="mt-6 text-lg" style="color: var(--text-soft);">
                Membership, events, partnerships, sponsorships, training — whatever brings you here, drop us a line and someone from our team will get back to you.
            </p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-eic grid lg:grid-cols-12 gap-8">
        <!-- Form -->
        <div class="lg:col-span-7" data-aos="fade-up">
            <div class="card">
                <h2 class="font-display font-bold text-2xl mb-6">Send us a message</h2>
                <form action="<?= url('/contact') ?>" method="POST" data-eic-form class="space-y-5">
                    <?= csrf_field() ?>
                    <!-- Honeypot -->
                    <input type="text" name="website" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0;" aria-hidden="true">

                    <div class="grid sm:grid-cols-2 gap-5">
                        <div>
                            <label class="form-label">Your name *</label>
                            <input type="text" name="contact_name" class="form-input <?= error_for('contact_name') ? 'is-invalid' : '' ?>" value="<?= old('contact_name') ?>" required maxlength="200">
                            <?php if ($e = error_for('contact_name')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                        </div>
                        <div>
                            <label class="form-label">Email *</label>
                            <input type="email" name="contact_email" class="form-input <?= error_for('contact_email') ? 'is-invalid' : '' ?>" value="<?= old('contact_email') ?>" required maxlength="100">
                            <?php if ($e = error_for('contact_email')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Subject *</label>
                        <input type="text" name="contact_subject" class="form-input <?= error_for('contact_subject') ? 'is-invalid' : '' ?>" value="<?= old('contact_subject') ?>" required maxlength="100">
                        <?php if ($e = error_for('contact_subject')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                    </div>

                    <div>
                        <label class="form-label">Message *</label>
                        <textarea name="contact_message" rows="6" class="form-textarea <?= error_for('contact_message') ? 'is-invalid' : '' ?>" required maxlength="5000"><?= old('contact_message') ?></textarea>
                        <?php if ($e = error_for('contact_message')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg">
                        Send message <i data-lucide="send" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- Info -->
        <aside class="lg:col-span-5 space-y-4" data-aos="fade-up" data-aos-delay="150">
            <div class="card">
                <div class="card-icon"><i data-lucide="mail" class="w-5 h-5"></i></div>
                <div class="font-display font-bold text-lg">Email</div>
                <a class="text-sm" href="mailto:info@eximintegratedclub.com" style="color: var(--text-soft);">info@eximintegratedclub.com</a>
            </div>

            <div class="card">
                <div class="card-icon" style="color: var(--highlight);"><i data-lucide="phone" class="w-5 h-5"></i></div>
                <div class="font-display font-bold text-lg">Phone</div>
                <p class="text-sm" style="color: var(--text-soft);">+91 98xxxxxxxx · Mon–Sat, 10am–7pm IST</p>
            </div>

            <div class="card">
                <div class="card-icon"><i data-lucide="map-pin" class="w-5 h-5"></i></div>
                <div class="font-display font-bold text-lg">Pan-India presence</div>
                <p class="text-sm" style="color: var(--text-soft);">Pune · Mumbai · Delhi · Chennai · Hyderabad · Ahmedabad · Baroda · Kolkata · Nagpur · Nasik · Patna</p>
            </div>

            <div class="card relative overflow-hidden" style="background: linear-gradient(135deg, var(--brand-navy), var(--brand-navy-700)); color: white;">
                <div class="font-display font-bold text-lg mb-2">Need to join the club?</div>
                <p class="text-sm mb-4" style="color: rgba(255,255,255,.85);">Membership is free and takes 2 minutes.</p>
                <a href="<?= url('/register') ?>" class="btn btn-accent btn-sm">Register now <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
            </div>
        </aside>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
