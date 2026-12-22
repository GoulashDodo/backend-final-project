<form method="post" action="actions/status.php" class="compact">
    <?php include __DIR__ . '/task_fields.php'; ?>
    <?php if (($page ?? '') === 'tasks'): ?>
        <input type="hidden" name="return" value="list">
        <?php if ($categoryId): ?><input type="hidden" name="filter_category" value="<?= $categoryId ?>"><?php endif ?>
        <?php if ($statusId): ?><input type="hidden" name="filter_status" value="<?= $statusId ?>"><?php endif ?>
    <?php endif ?>
    <select name="status" class="s<?= $task->status->id ?>" aria-label="Status for <?= e($task->title) ?>">
        <?php foreach ($statuses as $status): ?>
            <option value="<?= $status->id ?>" <?= $status->id === $task->status->id ? 'selected' : '' ?>><?= e($status->name) ?></option>
        <?php endforeach ?>
    </select>
    <button aria-label="Save status for <?= e($task->title) ?>">Save</button>
</form>
