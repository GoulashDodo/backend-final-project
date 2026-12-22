<form method="post" action="actions/archive.php" class="compact">
    <?php include __DIR__ . '/task_fields.php'; ?>
    <button name="action" value="<?= $task->isArchived() ? 'restore' : 'archive' ?>"
        aria-label="<?= $task->isArchived() ? 'Restore' : 'Archive' ?> <?= e($task->title) ?>">
        <?= $task->isArchived() ? 'Restore' : 'Archive' ?>
    </button>
</form>
