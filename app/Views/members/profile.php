<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-12">
    <div class="container-eic grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-3"><?php require __DIR__ . '/_sidebar.php'; ?></div>

        <div class="lg:col-span-9" data-aos="fade-up">
            <h1 class="font-display font-extrabold text-3xl mb-6">My Profile</h1>

            <div class="card">
                <form action="<?= url('/member/profile') ?>" method="POST" class="space-y-5" data-eic-form>
                    <?= csrf_field() ?>

                    <div class="grid sm:grid-cols-3 gap-5">
                        <div>
                            <label class="form-label">First name *</label>
                            <input type="text" name="f_name" required class="form-input" value="<?= e(old('f_name', $member['f_name'])) ?>" maxlength="100">
                        </div>
                        <div>
                            <label class="form-label">Middle name</label>
                            <input type="text" name="m_name" class="form-input" value="<?= e(old('m_name', $member['m_name'])) ?>" maxlength="100">
                        </div>
                        <div>
                            <label class="form-label">Last name *</label>
                            <input type="text" name="l_name" required class="form-input" value="<?= e(old('l_name', $member['l_name'])) ?>" maxlength="100">
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Company name *</label>
                        <input type="text" name="c_name" required class="form-input" value="<?= e(old('c_name', $member['c_name'])) ?>" maxlength="100">
                    </div>

                    <div class="grid sm:grid-cols-2 gap-5">
                        <div>
                            <label class="form-label">Personal mobile *</label>
                            <input type="tel" name="pmobile" required class="form-input" value="<?= e(old('pmobile', $member['pmobile'])) ?>" maxlength="20">
                        </div>
                        <div>
                            <label class="form-label">Company mobile</label>
                            <input type="tel" name="cmobile" class="form-input" value="<?= e(old('cmobile', $member['cmobile'])) ?>" maxlength="20">
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Company email</label>
                        <input type="email" name="c_email" class="form-input" value="<?= e(old('c_email', $member['c_email'])) ?>" maxlength="50">
                    </div>

                    <div>
                        <label class="form-label">Work type *</label>
                        <input type="text" name="work_type" required class="form-input" value="<?= e(old('work_type', $member['work_type'])) ?>" maxlength="200">
                    </div>

                    <div>
                        <label class="form-label">Address *</label>
                        <textarea name="address" rows="3" required class="form-textarea" maxlength="500"><?= e(old('address', $member['address'])) ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg">Save changes <i data-lucide="check" class="w-4 h-4"></i></button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php \App\Core\View::endSection(); ?>
