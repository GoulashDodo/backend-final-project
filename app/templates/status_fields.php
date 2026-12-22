<?php include __DIR__ . '/task_fields.php'; ?>
<?php if (in_array($page ?? '', ['tasks', 'board'], true)): ?>
    <input type="hidden" name="return" value="<?= $page === 'board' ? 'board' : 'list' ?>">
    <?php foreach ($filters as $key => $value): ?>
        <input type="hidden" name="filter_<?= e($key) ?>" value="<?= e((string) $value) ?>">
    <?php endforeach ?>
<?php endif ?>
