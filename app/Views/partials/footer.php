<footer class="footer">
    <div class="container-eic py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            <div>
                <div class="flex items-center gap-2.5 mb-4">
                    <span class="inline-flex w-10 h-10 items-center justify-center rounded-xl"
                          style="background: linear-gradient(135deg, var(--brand-navy), var(--brand-navy-700));">
                        <svg viewBox="0 0 32 32" class="w-6 h-6">
                            <path d="M16 4 L28 11 L28 21 L16 28 L4 21 L4 11 Z" fill="none" stroke="var(--brand-teal)" stroke-width="2"/>
                            <text x="16" y="20" text-anchor="middle" font-family="Plus Jakarta Sans" font-size="11" font-weight="800" fill="var(--brand-teal)">E</text>
                        </svg>
                    </span>
                    <div>
                        <div class="font-display font-bold text-base" style="color: var(--text);">EXIM Integrated Club</div>
                    </div>
                </div>
                <p class="text-sm leading-relaxed" style="color: var(--text-soft);">
                    A nationwide community connecting export-import professionals across India. Networking, events, training and trade enablement.
                </p>
                <div class="flex items-center gap-3 mt-5">
                    <a href="#" class="theme-toggle" aria-label="LinkedIn"><i data-lucide="linkedin" class="w-4 h-4"></i></a>
                    <a href="#" class="theme-toggle" aria-label="Facebook"><i data-lucide="facebook" class="w-4 h-4"></i></a>
                    <a href="#" class="theme-toggle" aria-label="Instagram"><i data-lucide="instagram" class="w-4 h-4"></i></a>
                    <a href="#" class="theme-toggle" aria-label="YouTube"><i data-lucide="youtube" class="w-4 h-4"></i></a>
                </div>
            </div>

            <div>
                <h4 class="font-display font-semibold text-sm uppercase tracking-wider mb-4" style="color: var(--text-soft);">Explore</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a class="hover:text-teal" style="color: var(--text);" href="<?= url('/about') ?>">About</a></li>
                    <li><a class="hover:text-teal" style="color: var(--text);" href="<?= url('/events') ?>">Events</a></li>
                    <li><a class="hover:text-teal" style="color: var(--text);" href="<?= url('/gallery') ?>">Gallery</a></li>
                    <li><a class="hover:text-teal" style="color: var(--text);" href="<?= url('/news') ?>">News</a></li>
                    <li><a class="hover:text-teal" style="color: var(--text);" href="<?= url('/press') ?>">Press</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-display font-semibold text-sm uppercase tracking-wider mb-4" style="color: var(--text-soft);">Engage</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a class="hover:text-teal" style="color: var(--text);" href="<?= url('/register') ?>">Join the Club</a></li>
                    <li><a class="hover:text-teal" style="color: var(--text);" href="<?= url('/stall-booking') ?>">Stall Booking</a></li>
                    <li><a class="hover:text-teal" style="color: var(--text);" href="<?= url('/candidate-registration') ?>">Job Candidates</a></li>
                    <li><a class="hover:text-teal" style="color: var(--text);" href="<?= url('/donor-registration') ?>">Blood Donor</a></li>
                    <li><a class="hover:text-teal" style="color: var(--text);" href="<?= url('/hazmat') ?>">Hazmat Training</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-display font-semibold text-sm uppercase tracking-wider mb-4" style="color: var(--text-soft);">Contact</h4>
                <ul class="space-y-2.5 text-sm" style="color: var(--text-soft);">
                    <li class="flex items-start gap-2"><i data-lucide="map-pin" class="w-4 h-4 mt-0.5 flex-shrink-0" style="color: var(--accent);"></i>India · Pune · Mumbai · Delhi · Chennai</li>
                    <li class="flex items-start gap-2"><i data-lucide="mail" class="w-4 h-4 mt-0.5 flex-shrink-0" style="color: var(--accent);"></i>info@eximintegratedclub.com</li>
                    <li class="flex items-start gap-2"><i data-lucide="phone" class="w-4 h-4 mt-0.5 flex-shrink-0" style="color: var(--accent);"></i>+91 98xxxxxxxx</li>
                </ul>

                <form action="<?= url('/newsletter/subscribe') ?>" method="POST" class="mt-5" data-eic-form>
                    <?= csrf_field() ?>
                    <label class="form-label">Newsletter</label>
                    <div class="flex gap-2">
                        <input type="email" name="email" placeholder="you@company.com" class="form-input flex-1" required>
                        <button class="btn btn-accent btn-sm" type="submit">
                            <i data-lucide="send" class="w-4 h-4"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="mt-14 pt-8 border-t flex flex-col md:flex-row items-start md:items-center justify-between gap-4 text-sm"
             style="border-color: var(--border); color: var(--text-muted);">
            <div>© <?= date('Y') ?> Exim Integrated Club. All rights reserved.</div>
            <div class="flex flex-wrap gap-x-5 gap-y-2">
                <a href="<?= url('/privacy') ?>" class="hover:text-teal">Privacy Policy</a>
                <a href="<?= url('/terms') ?>" class="hover:text-teal">Terms &amp; Conditions</a>
                <a href="<?= url('/refunds') ?>" class="hover:text-teal">Refunds &amp; Cancellations</a>
            </div>
        </div>
    </div>
</footer>
