<?php
$retry = !empty($error) && $action !== 'delete' && $id === $label?->id;
$currentColor = $retry && is_string($color) ? $color : $label?->color;
?>
<form method="post" action="actions/classification.php">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <input type="hidden" name="kind" value="<?= $kind ?>">
    <?php if ($label): ?><input type="hidden" name="id" value="<?= $label->id ?>"><?php endif ?>
    <label>Name
        <input type="text" name="name" required maxlength="50" value="<?= e($retry ? $name : ($label?->name ?? '')) ?>">
    </label>
    <label>Color
        <input type="color" name="color" value="<?= swatch($currentColor) ?>">
    </label>
    <label><input type="checkbox" name="neutral" value="1"
        <?= ($retry ? isset($_POST['neutral']) : ($label && !$currentColor)) ? 'checked' : '' ?>> Use default color</label>
    <button name="action" value="<?= $label ? 'edit' : 'create' ?>"><?= $label ? 'Save changes' : 'Create ' . $kind ?></button>
</form>
