<?php \App\Core\View::extend('layouts/app'); ?>
<?php \App\Core\View::section('content'); ?>

<section class="section pt-20" style="background: var(--gradient-hero); position: relative; overflow: hidden;">
    <div class="hero-blob blob-2"></div>
    <div class="container-eic relative z-10">
        <a href="<?= url('/events/pune-june-2026') ?>" class="inline-flex items-center gap-2 text-sm font-semibold mb-5" style="color: var(--accent);">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to event
        </a>
        <div class="max-w-3xl" data-aos="fade-up">
            <span class="pill pill-amber mb-3"><?= e($event['date_display']) ?> · Pune</span>
            <h1 class="font-display font-extrabold leading-tight" style="font-size: clamp(2rem, 4.5vw, 3.5rem); color: var(--text);">
                Networking <span class="text-gradient">Dinner</span>
            </h1>
            <p class="mt-4 text-lg" style="color: var(--text-soft);">
                Cap off the event with peers. <strong>EIC Members ₹<?= number_format($event['dinner_member']) ?></strong> · Others ₹<?= number_format($event['dinner_nonmember']) ?>.
            </p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-eic max-w-3xl" data-aos="fade-up">
        <div class="card">
            <h2 class="font-display font-bold text-2xl mb-6">Your details</h2>

            <form id="dinnerForm" action="<?= url('/events/pune-june-2026/dinner-registration') ?>" method="POST" class="space-y-5" data-eic-form>
                <?= csrf_field() ?>
                <input type="hidden" name="razorpay_payment_id"   id="razorpay_payment_id">
                <input type="hidden" name="razorpay_order_id"     id="razorpay_order_id">
                <input type="hidden" name="razorpay_signature"    id="razorpay_signature">

                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="form-label">First name *</label>
                        <input type="text" name="first_name" id="first_name" required class="form-input <?= error_for('first_name') ? 'is-invalid' : '' ?>" value="<?= old('first_name') ?>" maxlength="80">
                    </div>
                    <div>
                        <label class="form-label">Last name *</label>
                        <input type="text" name="last_name" id="last_name" required class="form-input <?= error_for('last_name') ? 'is-invalid' : '' ?>" value="<?= old('last_name') ?>" maxlength="80">
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" id="email" required class="form-input <?= error_for('email') ? 'is-invalid' : '' ?>" value="<?= old('email') ?>" maxlength="120">
                        <div id="memberHint" class="text-xs mt-1" style="color: var(--text-muted);">Enter your registered email — EIC members get the discounted rate.</div>
                    </div>
                    <div>
                        <label class="form-label">Mobile (10 digits) *</label>
                        <input type="tel" name="mobile" id="mobile" required pattern="[0-9]{10}" class="form-input <?= error_for('mobile') ? 'is-invalid' : '' ?>" value="<?= old('mobile') ?>" maxlength="10">
                    </div>
                </div>

                <div>
                    <label class="form-label">Company name</label>
                    <input type="text" name="company" id="company" class="form-input" value="<?= old('company') ?>" maxlength="200" placeholder="Enter your company name">
                </div>

                <div>
                    <label class="form-label">Category *</label>
                    <select name="category" required class="form-select <?= error_for('category') ? 'is-invalid' : '' ?>">
                        <option value="">Select category</option>
                        <?php foreach (array_keys($sectors) as $cat): ?>
                            <option value="<?= e($cat) ?>" <?= old('category') === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="form-label">Field / Sector *</label>
                    <?php $selected = \App\Core\Session::old('sector', ''); require __DIR__ . '/../partials/sector_multiselect.php'; ?>
                </div>

                <!-- Price summary -->
                <div class="surface-2 p-5 rounded-xl flex items-center justify-between">
                    <div>
                        <div class="text-sm" style="color: var(--text-soft);">Dinner fee</div>
                        <div class="font-display font-bold text-2xl"><span id="amountLabel">₹<?= number_format($event['dinner_nonmember']) ?></span></div>
                        <div id="memberPill" class="hidden mt-1">
                            <span class="pill" style="font-size: .7rem;">EIC Member rate ✓</span>
                        </div>
                    </div>
                    <button type="button" id="payBtn" class="btn btn-accent btn-lg" disabled>
                        <i data-lucide="credit-card" class="w-4 h-4"></i> Pay &amp; Register
                    </button>
                </div>
                <p class="text-xs" style="color: var(--text-muted);">Payment is securely handled by Razorpay. You'll receive a QR pass via email after successful payment.</p>
            </form>
        </div>
    </div>
</section>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
(function () {
    const RZP_KEY = <?= json_encode($rzp_key) ?>;
    const FEES = {
        member:    <?= (int) $event['dinner_member'] ?>,
        nonmember: <?= (int) $event['dinner_nonmember'] ?>,
    };

    const emailEl = document.getElementById('email');
    const mobileEl = document.getElementById('mobile');
    const firstEl = document.getElementById('first_name');
    const lastEl = document.getElementById('last_name');
    const companyEl = document.getElementById('company');
    const payBtn = document.getElementById('payBtn');
    const amountLabel = document.getElementById('amountLabel');
    const memberPill = document.getElementById('memberPill');
    const memberHint = document.getElementById('memberHint');
    const form = document.getElementById('dinnerForm');

    let isMember = false;

    // Enable pay button when required fields are filled
    function checkReady() {
        const ok = firstEl.value && lastEl.value && emailEl.value && /^\d{10}$/.test(mobileEl.value)
                   && form.querySelector('[name="category"]').value
                   && form.querySelector('[name="sector"]').value;
        payBtn.disabled = !ok;
    }
    ['input', 'change'].forEach(ev => form.addEventListener(ev, checkReady));
    checkReady();

    // Check membership when email blurs
    emailEl.addEventListener('blur', async () => {
        const email = emailEl.value.trim();
        if (!email) return;
        try {
            const fd = new FormData();
            fd.append('email', email);
            fd.append('_token', <?= json_encode(csrf_token()) ?>);
            const res = await fetch(<?= json_encode(url('/events/pune-june-2026/check-eic-email')) ?>, {
                method: 'POST', body: fd
            });
            const data = await res.json();
            isMember = !!data.is_member;
            const fee = isMember ? FEES.member : FEES.nonmember;
            amountLabel.textContent = '₹' + fee.toLocaleString('en-IN');
            memberPill.classList.toggle('hidden', !isMember);
            if (isMember) {
                memberHint.textContent = '✓ Verified EIC member — discounted rate applied.';
                memberHint.style.color = 'var(--accent)';
            } else {
                memberHint.textContent = 'Email not in our member list — standard rate applies.';
                memberHint.style.color = 'var(--text-muted)';
            }
        } catch (err) { /* network error — keep default rate */ }
    });

    // Open Razorpay checkout
    payBtn.addEventListener('click', async () => {
        payBtn.disabled = true;
        payBtn.innerHTML = '<span class="inline-block animate-spin rounded-full h-4 w-4 border-2 border-current border-t-transparent"></span> Preparing payment…';

        try {
            const fd = new FormData();
            fd.append('email', emailEl.value);
            fd.append('_token', <?= json_encode(csrf_token()) ?>);
            const res = await fetch(<?= json_encode(url('/events/pune-june-2026/dinner-registration/create-order')) ?>, {
                method: 'POST', body: fd
            });
            const order = await res.json();

            if (order.error) {
                window.eicToast(order.error, 'error');
                payBtn.disabled = false;
                payBtn.innerHTML = '<i data-lucide="credit-card" class="w-4 h-4"></i> Pay &amp; Register';
                if (window.lucide) window.lucide.createIcons();
                return;
            }

            const opts = {
                key: RZP_KEY,
                amount: order.amount,
                currency: order.currency,
                name: 'Exim Integrated Club',
                description: 'Networking Dinner – Pune Event June 2026',
                order_id: order.order_id,
                prefill: {
                    name: firstEl.value + ' ' + lastEl.value,
                    email: emailEl.value,
                    contact: mobileEl.value,
                },
                theme: { color: '#0B1F3A' },
                handler: function (response) {
                    document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
                    document.getElementById('razorpay_order_id').value   = response.razorpay_order_id;
                    document.getElementById('razorpay_signature').value  = response.razorpay_signature;
                    form.submit();
                },
                modal: {
                    ondismiss: function () {
                        payBtn.disabled = false;
                        payBtn.innerHTML = '<i data-lucide="credit-card" class="w-4 h-4"></i> Pay &amp; Register';
                        if (window.lucide) window.lucide.createIcons();
                    }
                }
            };

            new Razorpay(opts).open();
        } catch (err) {
            window.eicToast('Could not start payment. Please try again.', 'error');
            payBtn.disabled = false;
            payBtn.innerHTML = '<i data-lucide="credit-card" class="w-4 h-4"></i> Pay &amp; Register';
            if (window.lucide) window.lucide.createIcons();
        }
    });
})();
</script>

<?php \App\Core\View::endSection(); ?>
