<?php
/**
 * Reusable password input with show/hide eye toggle.
 *
 * Usage:
 *   <?php $name='password'; $label='Password'; $required=true; require __DIR__ . '/../partials/password_input.php'; ?>
 *
 * Variables (set in calling view; all optional except $name):
 *   $name           input name (required) — e.g. 'password'
 *   $label          field label — defaults to ucfirst($name)
 *   $placeholder    placeholder text
 *   $required       bool, default true
 *   $autocomplete   'current-password' | 'new-password' (default 'current-password')
 *   $minlength      int (default 0 = no min)
 *   $maxlength      int (default 72 = bcrypt safe limit)
 *   $error          string (error message, optional)
 *   $extraClass     extra CSS classes for the input
 *   $rightLink      ['href'=>'...', 'text'=>'...']  optional link rendered on the right of the label
 */
$name        = $name ?? 'password';
$label       = $label ?? ucfirst(str_replace('_', ' ', $name));
$placeholder = $placeholder ?? '••••••••';
$required    = $required ?? true;
$autocomplete= $autocomplete ?? 'current-password';
$minlength   = $minlength ?? 0;
$maxlength   = $maxlength ?? 72;
$error       = $error ?? null;
$extraClass  = $extraClass ?? '';
$rightLink   = $rightLink ?? null;
$inputId     = 'pw_' . preg_replace('/[^a-zA-Z0-9_]/', '_', $name) . '_' . substr(md5($name . microtime()), 0, 6);
?>
<div x-data="{ show: false }">
    <div class="flex items-center justify-between">
        <label class="form-label" for="<?= e($inputId) ?>"><?= e($label) ?><?= $required ? ' *' : '' ?></label>
        <?php if ($rightLink): ?>
            <a href="<?= e($rightLink['href'] ?? '#') ?>" class="text-xs" style="color: var(--accent);"><?= e($rightLink['text'] ?? '') ?></a>
        <?php endif; ?>
    </div>

    <div class="relative">
        <input
            :type="show ? 'text' : 'password'"
            type="password"
            id="<?= e($inputId) ?>"
            name="<?= e($name) ?>"
            <?= $required ? 'required' : '' ?>
            <?= $minlength > 0 ? 'minlength="' . (int) $minlength . '"' : '' ?>
            maxlength="<?= (int) $maxlength ?>"
            autocomplete="<?= e($autocomplete) ?>"
            class="form-input pr-12 <?= $error ? 'is-invalid' : '' ?> <?= e($extraClass) ?>"
            placeholder="<?= e($placeholder) ?>"
        >
        <button
            type="button"
            @click="show = !show"
            x-bind:aria-label="show ? 'Hide password' : 'Show password'"
            tabindex="-1"
            class="absolute inset-y-0 right-0 px-3 flex items-center transition"
            style="color: var(--text-muted);"
            onmouseover="this.style.color='var(--accent)'"
            onmouseout="this.style.color='var(--text-muted)'"
        >
            <!-- Eye (shown when input is hidden) -->
            <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                <circle cx="12" cy="12" r="3"/>
            </svg>
            <!-- Eye-off (shown when password is visible) -->
            <svg x-show="show" x-cloak xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
                <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
                <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
                <line x1="2" x2="22" y1="2" y2="22"/>
            </svg>
        </button>
    </div>

    <?php if ($error): ?><div class="form-error"><?= e($error) ?></div><?php endif; ?>
</div>
<?php
// Reset variables for next include in same request
unset($name, $label, $placeholder, $required, $autocomplete, $minlength, $maxlength, $error, $extraClass, $rightLink, $inputId);
?>
