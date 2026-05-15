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
                Exhibition <span class="text-gradient">Registration</span>
            </h1>
            <p class="mt-4 text-lg" style="color: var(--text-soft);">
                Free entry to the Exhibition cum Training floor. Register and we'll email you a QR-coded entry pass.
            </p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-eic max-w-3xl" data-aos="fade-up">
        <div class="card">
            <h2 class="font-display font-bold text-2xl mb-6">Your details</h2>
            <form action="<?= url('/events/pune-june-2026/exhibition-registration') ?>" method="POST" class="space-y-5" data-eic-form>
                <?= csrf_field() ?>

                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="form-label">First name *</label>
                        <input type="text" name="first_name" required class="form-input <?= error_for('first_name') ? 'is-invalid' : '' ?>" value="<?= old('first_name') ?>" maxlength="80">
                        <?php if ($e = error_for('first_name')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                    </div>
                    <div>
                        <label class="form-label">Last name *</label>
                        <input type="text" name="last_name" required class="form-input <?= error_for('last_name') ? 'is-invalid' : '' ?>" value="<?= old('last_name') ?>" maxlength="80">
                        <?php if ($e = error_for('last_name')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" required class="form-input <?= error_for('email') ? 'is-invalid' : '' ?>" value="<?= old('email') ?>" maxlength="120">
                        <?php if ($e = error_for('email')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                    </div>
                    <div>
                        <label class="form-label">Mobile (10 digits) *</label>
                        <input type="tel" name="mobile" required pattern="[0-9]{10}" class="form-input <?= error_for('mobile') ? 'is-invalid' : '' ?>" value="<?= old('mobile') ?>" maxlength="10">
                        <?php if ($e = error_for('mobile')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                    </div>
                </div>

                <div>
                    <label class="form-label">Company name</label>
                    <input type="text" name="company" class="form-input" value="<?= old('company') ?>" maxlength="200" placeholder="Enter your company name">
                </div>

                <div>
                    <label class="form-label">Category *</label>
                    <select name="category" required class="form-select <?= error_for('category') ? 'is-invalid' : '' ?>">
                        <option value="">Select category</option>
                        <?php foreach (array_keys($sectors) as $cat): ?>
                            <option value="<?= e($cat) ?>" <?= old('category') === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($e = error_for('category')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                </div>

                <div>
                    <label class="form-label">Field / Sector *</label>
                    <?php $selected = \App\Core\Session::old('sector', ''); require __DIR__ . '/../partials/sector_multiselect.php'; ?>
                    <?php if ($e = error_for('sector')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-full">
                    Register for Exhibition <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </form>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
