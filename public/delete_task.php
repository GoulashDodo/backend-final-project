<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
$task = $repository->find(requestId('id')) ?? pageError(404, 'The task no longer exists.');
$title = 'Confirm permanent deletion';
include __DIR__ . '/../app/templates/header.php';
?>
<section class="panel">
    <h2><?= e($task->title) ?></h2>
    <p>This permanently deletes task #<?= $task->id ?>, its subtasks, status history and tag links.
        Shared tags and categories remain available. <strong>This cannot be undone.</strong></p>
    <form method="post" action="actions/delete.php" class="actions">
        <?php include __DIR__ . '/../app/templates/task_fields.php'; ?>
        <a href="task.php?id=<?= $task->id ?>">Cancel</a>
        <button class="danger" name="confirm" value="delete">Permanently delete task</button>
    </form>
</section>
<?php include __DIR__ . '/../app/templates/footer.php'; ?>
