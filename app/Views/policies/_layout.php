<?php
/**
 * Shared header for policy pages.
 * Set $heading and $subheading before including this partial.
 */
/** @var string $heading */
/** @var string $subheading */
?>
<section class="section pt-20" style="background: var(--gradient-hero); position: relative; overflow: hidden;">
    <div class="hero-blob blob-1"></div>
    <div class="container-eic relative z-10">
        <div class="max-w-3xl" data-aos="fade-up">
            <span class="pill mb-4">Legal</span>
            <h1 class="font-display font-extrabold leading-tight" style="font-size: clamp(2rem, 4.5vw, 3.5rem); color: var(--text);">
                <?= e($heading ?? '') ?>
            </h1>
            <p class="mt-4 text-base" style="color: var(--text-soft);"><?= e($subheading ?? '') ?></p>
            <p class="mt-2 text-xs uppercase tracking-wider" style="color: var(--text-muted);">Last updated: <?= date('F Y') ?></p>
        </div>
    </div>
</section>
