<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-20" style="background: var(--gradient-hero); position: relative; overflow: hidden;">
    <div class="hero-blob blob-1"></div>
    <div class="container-eic relative z-10">
        <div class="max-w-3xl" data-aos="fade-up">
            <span class="pill mb-4">Talent Pool</span>
            <h1 class="font-display font-extrabold leading-tight" style="font-size: clamp(2.25rem, 5vw, 4rem); color: var(--text);">
                Looking for a job in <span class="text-gradient">EXIM industry?</span>
            </h1>
            <p class="mt-6 text-lg" style="color: var(--text-soft);">
                Register your profile with EIC. Hiring companies in shipping, freight, customs and logistics will reach out when they have openings that match your experience.
            </p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-eic max-w-3xl" data-aos="fade-up">
        <div class="card">
            <h2 class="font-display font-bold text-2xl mb-6">Candidate registration</h2>
            <form action="<?= url('/candidate-registration') ?>" method="POST" enctype="multipart/form-data" class="space-y-5" data-eic-form>
                <?= csrf_field() ?>

                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="form-label">Full name *</label>
                        <input type="text" name="c_name" required class="form-input <?= error_for('c_name') ? 'is-invalid' : '' ?>" value="<?= old('c_name') ?>" maxlength="50">
                    </div>
                    <div>
                        <label class="form-label">Mobile *</label>
                        <input type="tel" name="c_number" required class="form-input <?= error_for('c_number') ? 'is-invalid' : '' ?>" value="<?= old('c_number') ?>">
                    </div>
                </div>

                <div>
                    <label class="form-label">Email *</label>
                    <input type="email" name="c_email" required class="form-input <?= error_for('c_email') ? 'is-invalid' : '' ?>" value="<?= old('c_email') ?>" maxlength="50">
                </div>

                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="form-label">Current company</label>
                        <input type="text" name="company_name" class="form-input" value="<?= old('company_name') ?>" maxlength="50">
                    </div>
                    <div>
                        <label class="form-label">Current position</label>
                        <input type="text" name="position" class="form-input" value="<?= old('position') ?>" maxlength="50">
                    </div>
                </div>

                <div class="grid sm:grid-cols-3 gap-5">
                    <div>
                        <label class="form-label">Years of experience *</label>
                        <input type="text" name="work_exp" required class="form-input <?= error_for('work_exp') ? 'is-invalid' : '' ?>" value="<?= old('work_exp') ?>" maxlength="10">
                    </div>
                    <div>
                        <label class="form-label">Department</label>
                        <input type="text" name="work_dep" class="form-input" value="<?= old('work_dep') ?>" maxlength="255">
                    </div>
                    <div>
                        <label class="form-label">Area of job</label>
                        <input type="text" name="area_of_job" class="form-input" value="<?= old('area_of_job') ?>" maxlength="30">
                    </div>
                </div>

                <div>
                    <label class="form-label">Education *</label>
                    <input type="text" name="c_education" required class="form-input <?= error_for('c_education') ? 'is-invalid' : '' ?>" value="<?= old('c_education') ?>" maxlength="255">
                </div>

                <div>
                    <label class="form-label">Key achievements / strengths</label>
                    <textarea name="c_achievements" rows="3" class="form-textarea"><?= old('c_achievements') ?></textarea>
                </div>

                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="form-label">Current salary (₹/month)</label>
                        <input type="text" name="salary_from_date" class="form-input" value="<?= old('salary_from_date') ?>" maxlength="30">
                    </div>
                    <div>
                        <label class="form-label">Expected salary (₹/month)</label>
                        <input type="text" name="salary_to_date" class="form-input" value="<?= old('salary_to_date') ?>" maxlength="30">
                    </div>
                </div>

                <div>
                    <label class="form-label">Resume (PDF/DOC, max 5MB)</label>
                    <input type="file" name="resume_file" accept=".pdf,.doc,.docx" class="form-input">
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-full">Submit profile <i data-lucide="arrow-right" class="w-4 h-4"></i></button>
            </form>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
