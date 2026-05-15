<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-20" style="background: var(--gradient-hero); position: relative; overflow: hidden;">
    <div class="hero-blob blob-2"></div>
    <div class="container-eic relative z-10">
        <div class="max-w-3xl" data-aos="fade-up">
            <span class="pill mb-4">EIC Cares</span>
            <h1 class="font-display font-extrabold leading-tight" style="font-size: clamp(2.25rem, 5vw, 4rem); color: var(--text);">
                Become a <span class="text-gradient">blood donor</span>.
            </h1>
            <p class="mt-6 text-lg" style="color: var(--text-soft);">
                The EIC Emergency Donor Network connects members across cities to respond fast when someone in our community needs blood.
            </p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-eic max-w-3xl" data-aos="fade-up">
        <div class="card">
            <h2 class="font-display font-bold text-2xl mb-6">Donor registration</h2>
            <form action="<?= url('/donor-registration') ?>" method="POST" class="space-y-5" data-eic-form>
                <?= csrf_field() ?>

                <div class="grid sm:grid-cols-3 gap-5">
                    <div>
                        <label class="form-label">First name *</label>
                        <input type="text" name="f_name" required class="form-input <?= error_for('f_name') ? 'is-invalid' : '' ?>" value="<?= old('f_name') ?>" maxlength="20">
                    </div>
                    <div>
                        <label class="form-label">Middle name</label>
                        <input type="text" name="m_name" class="form-input" value="<?= old('m_name') ?>" maxlength="20">
                    </div>
                    <div>
                        <label class="form-label">Last name *</label>
                        <input type="text" name="l_name" required class="form-input <?= error_for('l_name') ? 'is-invalid' : '' ?>" value="<?= old('l_name') ?>" maxlength="20">
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="form-label">City *</label>
                        <select name="city_id" required class="form-select <?= error_for('city_id') ? 'is-invalid' : '' ?>">
                            <option value="">Select city</option>
                            <?php foreach ($cities as $c): ?>
                                <option value="<?= (int) $c['id'] ?>" <?= old('city_id') == $c['id'] ? 'selected' : '' ?>><?= e($c['city_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Blood group *</label>
                        <select name="blood_group" required class="form-select <?= error_for('blood_group') ? 'is-invalid' : '' ?>">
                            <option value="">Select group</option>
                            <?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg): ?>
                                <option value="<?= e($bg) ?>" <?= old('blood_group') === $bg ? 'selected' : '' ?>><?= e($bg) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="form-label">Personal mobile *</label>
                        <input type="tel" name="pmobile" required class="form-input <?= error_for('pmobile') ? 'is-invalid' : '' ?>" value="<?= old('pmobile') ?>" maxlength="10">
                    </div>
                    <div>
                        <label class="form-label">Other mobile</label>
                        <input type="tel" name="omobile" class="form-input" value="<?= old('omobile') ?>" maxlength="10">
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="form-label">Personal email *</label>
                        <input type="email" name="p_email" required class="form-input <?= error_for('p_email') ? 'is-invalid' : '' ?>" value="<?= old('p_email') ?>" maxlength="50">
                    </div>
                    <div>
                        <label class="form-label">Other email</label>
                        <input type="email" name="o_email" class="form-input" value="<?= old('o_email') ?>" maxlength="50">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-full">Register as donor <i data-lucide="heart" class="w-4 h-4"></i></button>
            </form>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
