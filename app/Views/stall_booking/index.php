<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-20" style="background: var(--gradient-hero); position: relative; overflow: hidden;">
    <div class="hero-blob blob-1"></div>
    <div class="hero-blob blob-2"></div>
    <div class="container-eic relative z-10">
        <div class="max-w-3xl" data-aos="fade-up">
            <span class="pill pill-amber mb-4">Exhibition · Stall Booking</span>
            <h1 class="font-display font-extrabold leading-tight" style="font-size: clamp(2.25rem, 5vw, 4rem); color: var(--text);">
                Showcase your business at our <span class="text-gradient">flagship exhibition</span>.
            </h1>
            <p class="mt-6 text-lg" style="color: var(--text-soft);">
                Reach hundreds of EXIM industry decision-makers in one place. Reserve your stall and let us help you put your services in front of the right audience.
            </p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-eic grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-7" data-aos="fade-up">
            <div class="card">
                <h2 class="font-display font-bold text-2xl mb-6">Reserve a stall</h2>
                <form action="<?= url('/stall-booking') ?>" method="POST" class="space-y-5" data-eic-form>
                    <?= csrf_field() ?>
                    <input type="text" name="website" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0;" aria-hidden="true">

                    <div>
                        <label class="form-label">Company name *</label>
                        <input type="text" name="company_name" required class="form-input <?= error_for('company_name') ? 'is-invalid' : '' ?>" value="<?= old('company_name') ?>" maxlength="255">
                        <?php if ($e = error_for('company_name')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-5">
                        <div>
                            <label class="form-label">Contact person *</label>
                            <input type="text" name="contact_person" required class="form-input <?= error_for('contact_person') ? 'is-invalid' : '' ?>" value="<?= old('contact_person') ?>">
                            <?php if ($e = error_for('contact_person')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                        </div>
                        <div>
                            <label class="form-label">Mobile *</label>
                            <input type="tel" name="mobile" required class="form-input <?= error_for('mobile') ? 'is-invalid' : '' ?>" value="<?= old('mobile') ?>" maxlength="20">
                            <?php if ($e = error_for('mobile')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-5">
                        <div>
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" required class="form-input <?= error_for('email') ? 'is-invalid' : '' ?>" value="<?= old('email') ?>">
                            <?php if ($e = error_for('email')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                        </div>
                        <div>
                            <label class="form-label">City *</label>
                            <input type="text" name="city" required class="form-input <?= error_for('city') ? 'is-invalid' : '' ?>" value="<?= old('city') ?>" maxlength="100">
                            <?php if ($e = error_for('city')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                        </div>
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

                    <div>
                        <label class="form-label">Company profile</label>
                        <textarea name="company_profile" rows="5" class="form-textarea" maxlength="5000" placeholder="Tell us a bit about your company and what you'd showcase at the stall."><?= old('company_profile') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-full">
                        Submit booking enquiry <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
        </div>

        <aside class="lg:col-span-5 space-y-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card">
                <div class="card-icon"><i data-lucide="users" class="w-5 h-5"></i></div>
                <div class="font-display font-bold text-lg mb-1">Direct industry access</div>
                <p class="text-sm" style="color: var(--text-soft);">Hundreds of pre-qualified buyers and decision-makers from the EXIM industry attend in person.</p>
            </div>

            <div class="card">
                <div class="card-icon" style="color: var(--highlight);"><i data-lucide="layout-grid" class="w-5 h-5"></i></div>
                <div class="font-display font-bold text-lg mb-1">Flexible stall sizes</div>
                <p class="text-sm" style="color: var(--text-soft);">From basic display tables to premium island stalls — pick what fits your goals.</p>
            </div>

            <div class="card">
                <div class="card-icon"><i data-lucide="trophy" class="w-5 h-5"></i></div>
                <div class="font-display font-bold text-lg mb-1">Brand visibility</div>
                <p class="text-sm" style="color: var(--text-soft);">Get featured in event collateral, the program booklet, and post-event coverage.</p>
            </div>
        </aside>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
