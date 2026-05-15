<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-20" style="background: var(--gradient-hero); position: relative; overflow: hidden;">
    <div class="hero-blob blob-1"></div>
    <div class="container-eic relative z-10 max-w-3xl">
        <div class="text-center mb-10" data-aos="fade-up">
            <span class="pill mb-4">Membership</span>
            <h1 class="font-display font-extrabold" style="font-size: clamp(2rem, 4.5vw, 3.5rem); color: var(--text);">
                Join the <span class="text-gradient">EXIM Integrated Club</span>
            </h1>
            <p class="mt-4 text-base" style="color: var(--text-soft);">Free to join · Approval typically within 1 working day · You'll receive event invites and the newsletter.</p>
        </div>

        <div class="card" data-aos="fade-up" data-aos-delay="100">
            <form action="<?= url('/register') ?>" method="POST" class="space-y-5" data-eic-form>
                <?= csrf_field() ?>

                <!-- Personal -->
                <h3 class="font-display font-bold text-lg mt-2">Personal details</h3>
                <div class="grid sm:grid-cols-3 gap-5">
                    <div>
                        <label class="form-label">First name *</label>
                        <input type="text" name="f_name" required class="form-input <?= error_for('f_name') ? 'is-invalid' : '' ?>" value="<?= old('f_name') ?>" maxlength="100">
                        <?php if ($e = error_for('f_name')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                    </div>
                    <div>
                        <label class="form-label">Middle name</label>
                        <input type="text" name="m_name" class="form-input" value="<?= old('m_name') ?>" maxlength="100">
                    </div>
                    <div>
                        <label class="form-label">Last name *</label>
                        <input type="text" name="l_name" required class="form-input <?= error_for('l_name') ? 'is-invalid' : '' ?>" value="<?= old('l_name') ?>" maxlength="100">
                        <?php if ($e = error_for('l_name')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="form-label">Date of birth *</label>
                        <input type="date" name="dob" required class="form-input <?= error_for('dob') ? 'is-invalid' : '' ?>" value="<?= old('dob') ?>">
                        <?php if ($e = error_for('dob')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                    </div>
                    <div>
                        <label class="form-label">City / Port *</label>
                        <select name="city_port" required class="form-select <?= error_for('city_port') ? 'is-invalid' : '' ?>">
                            <option value="">Select your city / port</option>
                            <?php foreach ($cities as $c): ?>
                                <option value="<?= e($c) ?>" <?= old('city_port') === $c ? 'selected' : '' ?>><?= e($c) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if ($e = error_for('city_port')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                    </div>
                </div>

                <!-- Company -->
                <h3 class="font-display font-bold text-lg mt-4">Company details</h3>
                <div>
                    <label class="form-label">Company name *</label>
                    <input type="text" name="c_name" required class="form-input <?= error_for('c_name') ? 'is-invalid' : '' ?>" value="<?= old('c_name') ?>" maxlength="100">
                    <?php if ($e = error_for('c_name')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                </div>

                <div>
                    <label class="form-label">Type of work *</label>
                    <select name="work_type" required class="form-select <?= error_for('work_type') ? 'is-invalid' : '' ?>">
                        <option value="">Select your area</option>
                        <?php foreach ($workTypes as $w): ?>
                            <option value="<?= e($w) ?>" <?= old('work_type') === $w ? 'selected' : '' ?>><?= e($w) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($e = error_for('work_type')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                </div>

                <div>
                    <label class="form-label">Specifics (optional)</label>
                    <input type="text" name="p_specify" class="form-input" value="<?= old('p_specify') ?>" maxlength="100" placeholder="e.g. NVOCC agent, freight forwarder, ICD operator">
                </div>

                <!-- Contact -->
                <h3 class="font-display font-bold text-lg mt-4">Contact</h3>
                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="form-label">Personal email *</label>
                        <input type="email" name="p_email" required class="form-input <?= error_for('p_email') ? 'is-invalid' : '' ?>" value="<?= old('p_email') ?>" maxlength="50">
                        <?php if ($e = error_for('p_email')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                    </div>
                    <div>
                        <label class="form-label">Company email</label>
                        <input type="email" name="c_email" class="form-input" value="<?= old('c_email') ?>" maxlength="50">
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="form-label">Personal mobile *</label>
                        <input type="tel" name="pmobile" required class="form-input <?= error_for('pmobile') ? 'is-invalid' : '' ?>" value="<?= old('pmobile') ?>" maxlength="20" placeholder="98xxxxxxxx">
                        <?php if ($e = error_for('pmobile')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                    </div>
                    <div>
                        <label class="form-label">Company mobile</label>
                        <input type="tel" name="cmobile" class="form-input" value="<?= old('cmobile') ?>" maxlength="20">
                    </div>
                </div>

                <div>
                    <label class="form-label">Address *</label>
                    <textarea name="address" rows="3" required class="form-textarea <?= error_for('address') ? 'is-invalid' : '' ?>" maxlength="500"><?= old('address') ?></textarea>
                    <?php if ($e = error_for('address')): ?><div class="form-error"><?= e($e) ?></div><?php endif; ?>
                </div>

                <!-- Password -->
                <h3 class="font-display font-bold text-lg mt-4">Set a password</h3>
                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <?php
                        $name = 'password';
                        $label = 'Password';
                        $autocomplete = 'new-password';
                        $minlength = 8;
                        $error = error_for('password');
                        require __DIR__ . '/../partials/password_input.php';
                        ?>
                        <div class="text-xs mt-1" style="color: var(--text-muted);">At least 8 characters.</div>
                    </div>
                    <div>
                        <?php
                        $name = 'password_confirmation';
                        $label = 'Confirm password';
                        $autocomplete = 'new-password';
                        $minlength = 8;
                        require __DIR__ . '/../partials/password_input.php';
                        ?>
                    </div>
                </div>

                <label class="flex items-start gap-3 cursor-pointer pt-2">
                    <input type="checkbox" name="agree" value="1" required class="mt-1 w-5 h-5 rounded" <?= old('agree') ? 'checked' : '' ?>>
                    <span class="text-sm" style="color: var(--text-soft);">
                        I agree to the <a href="<?= url('/terms') ?>" target="_blank" style="color: var(--accent);">Terms &amp; Conditions</a> and <a href="<?= url('/privacy') ?>" target="_blank" style="color: var(--accent);">Privacy Policy</a>.
                    </span>
                </label>

                <button type="submit" class="btn btn-primary w-full btn-lg">
                    Submit registration <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>

                <p class="text-center text-sm" style="color: var(--text-soft);">
                    Already a member? <a href="<?= url('/login') ?>" class="font-semibold" style="color: var(--accent);">Sign in</a>
                </p>
            </form>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
