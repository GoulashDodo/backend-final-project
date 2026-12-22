<form method="post" action="actions/status.php" class="compact">
    <?php include __DIR__ . '/status_fields.php'; ?>
    <select name="status" class="s<?= $task->status->id ?>" aria-label="Status for <?= e($task->title) ?>">
        <?php foreach ($statuses as $status): ?>
            <option value="<?= $status->id ?>" <?= $status->id === $task->status->id ? 'selected' : '' ?>><?= e($status->name) ?></option>
        <?php endforeach ?>
    </select>
    <button aria-label="Save status for <?= e($task->title) ?>">Save</button>
</form>
