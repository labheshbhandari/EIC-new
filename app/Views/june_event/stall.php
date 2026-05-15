<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-20" style="background: var(--gradient-hero); position: relative; overflow: hidden;">
    <div class="hero-blob blob-1"></div>
    <div class="container-eic relative z-10">
        <a href="<?= url('/events/pune-june-2026') ?>" class="inline-flex items-center gap-2 text-sm font-semibold mb-5" style="color: var(--accent);">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to event
        </a>
        <div class="max-w-3xl" data-aos="fade-up">
            <span class="pill mb-3"><?= e($event['date_display']) ?> · Pune</span>
            <h1 class="font-display font-extrabold leading-tight" style="font-size: clamp(2rem, 4.5vw, 3.5rem); color: var(--text);">
                Stall <span class="text-gradient">Booking</span>
            </h1>
            <p class="mt-4 text-lg" style="color: var(--text-soft);">
                Reserve a stall to showcase your business to a focused industry audience. Stall booking is confirmed only after 100% advance payment to EIC.
            </p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-eic max-w-3xl" data-aos="fade-up">
        <div class="card">
            <h2 class="font-display font-bold text-2xl mb-6">Book your stall</h2>
            <form action="<?= url('/events/pune-june-2026/stall-booking') ?>" method="POST" class="space-y-5" data-eic-form>
                <?= csrf_field() ?>

                <div>
                    <label class="form-label">Company name *</label>
                    <input type="text" name="company_name" required class="form-input <?= error_for('company_name') ? 'is-invalid' : '' ?>" value="<?= old('company_name') ?>" maxlength="255" placeholder="Enter your company name">
                    <?php if ($e = error_for('company_name')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                </div>

                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="form-label">Contact person name *</label>
                        <input type="text" name="contact_person" required class="form-input <?= error_for('contact_person') ? 'is-invalid' : '' ?>" value="<?= old('contact_person') ?>" maxlength="255" placeholder="Full name of the contact person">
                        <?php if ($e = error_for('contact_person')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                    </div>
                    <div>
                        <label class="form-label">Mobile (10 digits) *</label>
                        <input type="tel" name="mobile" required pattern="[0-9]{10}" class="form-input <?= error_for('mobile') ? 'is-invalid' : '' ?>" value="<?= old('mobile') ?>" maxlength="10">
                        <?php if ($e = error_for('mobile')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" required class="form-input <?= error_for('email') ? 'is-invalid' : '' ?>" value="<?= old('email') ?>" maxlength="255" placeholder="name@company.com">
                        <?php if ($e = error_for('email')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                    </div>
                    <div>
                        <label class="form-label">Industry type *</label>
                        <select name="industry_type" required class="form-select <?= error_for('industry_type') ? 'is-invalid' : '' ?>">
                            <option value="">Select industry</option>
                            <?php foreach ($industries as $ind): ?>
                                <option value="<?= e($ind) ?>" <?= old('industry_type') === $ind ? 'selected' : '' ?>><?= e($ind) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if ($e = error_for('industry_type')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                    </div>
                </div>

                <div>
                    <label class="form-label">Brief company profile *</label>
                    <textarea name="company_profile" rows="5" required class="form-textarea <?= error_for('company_profile') ? 'is-invalid' : '' ?>" maxlength="5000" placeholder="Tell us about your company, services, and what you'd showcase at the stall."><?= old('company_profile') ?></textarea>
                    <?php if ($e = error_for('company_profile')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                </div>

                <div>
                    <label class="form-label">City *</label>
                    <input type="text" name="city" required class="form-input <?= error_for('city') ? 'is-invalid' : '' ?>" value="<?= old('city') ?>" maxlength="100" placeholder="City where your company is based">
                    <?php if ($e = error_for('city')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-full">
                    Submit stall booking <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </form>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
