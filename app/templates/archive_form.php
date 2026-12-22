<form method="post" action="actions/archive.php" class="compact">
    <?php include __DIR__ . '/task_fields.php'; ?>
    <button name="action" value="<?= $task->isArchived() ? 'restore' : 'archive' ?>">
        <?= $task->isArchived() ? 'Restore' : 'Archive' ?>
    </button>
</form>
