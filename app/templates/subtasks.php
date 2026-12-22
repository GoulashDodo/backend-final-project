<section class="panel" id="subtasks">
    <h2>Subtasks <small><?= $task->getSubtaskProgress() ?>% complete</small></h2>
    <form class="child" action="actions/subtask.php" method="post">
        <?php include __DIR__ . '/task_fields.php'; ?>
        <label>New subtask<input type="text" name="title" maxlength="100" required
            value="<?= isset($invalidChild) ? '' : e($submittedTitle ?? '') ?>"></label>
        <button name="action" value="add">Add</button>
    </form>
    <?php if (!$subtasks): ?><p><em>No subtasks</em></p><?php endif ?>
    <ul>
        <?php foreach ($subtasks as $child): ?>
            <li>
                <form class="child compact" action="actions/subtask.php" method="post">
                    <?php include __DIR__ . '/task_fields.php'; ?>
                    <input type="hidden" name="child" value="<?= (int) $child['subtask_id'] ?>">
                    <label><?= $child['is_completed'] ? 'Completed' : 'Open' ?> subtask
                        <input type="text" name="title" required maxlength="100"
                            value="<?= e(($invalidChild ?? null) === $child['subtask_id'] ? $submittedTitle : $child['title']) ?>">
                    </label>
                    <button name="action" value="rename">Rename</button>
                    <button name="action" value="<?= $child['is_completed'] ? 'reopen' : 'complete' ?>" formnovalidate>
                        <?= $child['is_completed'] ? 'Reopen' : 'Complete' ?>
                    </button>
                    <button class="danger" name="action" value="delete" formnovalidate>Delete</button>
                </form>
            </li>
        <?php endforeach ?>
    </ul>
</section>
