<?php [$move, $next] = $quickMoves[$task->status->id]; ?>
<article class="board-card" id="task-<?= $task->id ?>">
    <h3><a href="task.php?id=<?= $task->id ?>"><?= e($task->title) ?></a></h3>
    <div class="card-info">
        <span><?= e($task->category->name) ?></span>
        <span class="p<?= $task->priority->id ?>"><?= e($task->priority->name) ?> priority</span>
    </div>
    <?php if ($task->hasDueDate()): ?>
        <div>Due <?= displayTime($task->due) ?> <?= $task->isOverdue() ? '<strong class="late">Overdue</strong>' : '' ?></div>
    <?php endif ?>
    <?php if ($task->subtaskCount): ?>
        <small>Subtasks <?= $task->getSubtaskProgress() ?>%</small>
    <?php endif ?>
    <div class="moves">
        <form class="compact" method="post" action="actions/status.php">
            <?php include __DIR__ . '/status_fields.php'; ?>
            <button name="status" value="<?= $next ?>" aria-label="<?= $move ?> <?= e($task->title) ?>"><?= $move ?></button>
        </form>
        <details>
            <summary aria-label="Move <?= e($task->title) ?>">Move</summary>
            <?php include __DIR__ . '/status_form.php'; ?>
        </details>
    </div>
</article>
