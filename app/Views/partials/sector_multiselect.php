<?php
/**
 * Sector multi-select.
 * Vars expected:
 *   $sectors  — array from config/sectors.php
 *   $selected — comma-separated string of currently selected sectors (optional)
 */
$selected = $selected ?? '';
$selectedList = $selected ? array_map('trim', explode(',', $selected)) : [];
?>

<div x-data='{
    cat: "",
    open: { "Service Provider": false, "Exporter / Importer": false },
    selected: <?= json_encode($selectedList, JSON_UNESCAPED_SLASHES) ?>,
    toggle(item) {
        const i = this.selected.indexOf(item);
        if (i === -1) this.selected.push(item); else this.selected.splice(i, 1);
    },
    has(item) { return this.selected.indexOf(item) !== -1; },
    onCategoryChange() {
        this.selected = [];
        this.open["Service Provider"] = false;
        this.open["Exporter / Importer"] = false;
    }
}' x-init='$watch("cat", () => onCategoryChange())'>

    <input type="hidden" name="sector" :value="selected.join(', ')">

    <div class="space-y-3">
        <?php foreach ($sectors as $cat => $items): ?>
            <div x-show='cat === "<?= e($cat) ?>"' x-cloak class="space-y-2">
                <p class="text-xs uppercase tracking-wider font-semibold" style="color: var(--text-muted);">
                    Choose your <?= e($cat) ?> sector(s) — pick at least one
                </p>
                <div class="grid sm:grid-cols-2 gap-2">
                    <?php foreach ($items as $item): ?>
                        <label class="flex items-start gap-2 p-3 rounded-lg cursor-pointer transition"
                               :class='has("<?= e(addslashes($item)) ?>") ? "ring-2" : ""'
                               style="background: var(--surface-2); border: 1px solid var(--border);">
                            <input type="checkbox"
                                   value="<?= e($item) ?>"
                                   :checked='has("<?= e(addslashes($item)) ?>")'
                                   @change='toggle("<?= e(addslashes($item)) ?>")'
                                   class="mt-0.5 w-4 h-4 flex-shrink-0">
                            <span class="text-sm" style="color: var(--text);"><?= e($item) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <p x-show='cat === ""' class="text-sm" style="color: var(--text-muted);">
            Select your category above to see relevant sectors.
        </p>
    </div>

    <!-- Embed the data binding for the parent <select name="category"> -->
    <script>
      document.addEventListener('alpine:initialized', function () {
        var sel = document.querySelector('[name="category"]');
        if (!sel) return;
        // sync category -> Alpine state
        sel.addEventListener('change', function (e) {
            var root = sel.closest('form').querySelector('[x-data]');
            if (root && root._x_dataStack) {
                root._x_dataStack[0].cat = e.target.value;
            }
        });
        if (sel.value) sel.dispatchEvent(new Event('change'));
      });
    </script>
</div>
