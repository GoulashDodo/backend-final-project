<form method="post" action="actions/status.php" class="compact">
    <?php include __DIR__ . '/task_fields.php'; ?>
    <?php if (($page ?? '') === 'tasks'): ?>
        <input type="hidden" name="return" value="list">
        <?php foreach ($filters as $key => $value): ?>
            <input type="hidden" name="filter_<?= e($key) ?>" value="<?= e((string) $value) ?>">
        <?php endforeach ?>
    <?php endif ?>
    <select name="status" class="s<?= $task->status->id ?>" aria-label="Status for <?= e($task->title) ?>">
        <?php foreach ($statuses as $status): ?>
            <option value="<?= $status->id ?>" <?= $status->id === $task->status->id ? 'selected' : '' ?>><?= e($status->name) ?></option>
        <?php endforeach ?>
    </select>
    <button aria-label="Save status for <?= e($task->title) ?>">Save</button>
</form>
