<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
$task = $repository->find(requestId('id'));
if (!$task) {
    pageError(404, 'There is no task with this ID.');
}
$subtasks = $repository->subtasks($task->id);
$history = $repository->history($task->id);
$title = 'Task #' . $task->id;
$dates = [
    'Planned start' => $task->start,
    'Due date' => $task->due,
    'Created' => $task->created,
    'Last modified' => $task->updated,
];
if ($task->isCompleted()) {
    $dates['Completed'] = $task->completed;
}
if ($task->isArchived()) {
    $dates['Archived'] = $task->archived;
}
include __DIR__ . '/../app/templates/header.php';
?>
<a href="tasks.php">&larr; Back to task list</a>
<article class="panel detail">
    <h2><?= e($task->title) ?></h2>
    <p><?= trim($task->description ?? '') === '' ? '<em>No description</em>' : nl2br(e($task->description)) ?></p>
    <div class="columns">
        <dl>
            <dt>Category</dt><dd><?= e($task->category->name) ?></dd>
            <dt>Status</dt><dd class="s<?= $task->status->id ?>"><?= e($task->status->name) ?></dd>
            <dt>Priority</dt><dd class="p<?= $task->priority->id ?>"><?= e($task->priority->name) ?></dd>
            <dt>Difficulty</dt><dd><?= e($task->difficulty->name) ?></dd>
            <dt>Tags</dt><dd><?php include __DIR__ . '/../app/templates/tags.php'; ?></dd>
        </dl>
        <dl>
            <?php foreach ($dates as $name => $value): ?>
                <dt><?= e($name) ?></dt><dd><?= $value ? displayTime($value) : 'No deadline' ?>
                <?php if ($name === 'Due date' && $task->isOverdue()): ?><strong class="late">Overdue</strong><?php endif ?>
                </dd>
            <?php endforeach ?>
        </dl>
    </div>
</article>
<div class="columns">
    <section class="panel">
        <h2>Subtasks <?php if ($subtasks): ?><small><?= $task->getSubtaskProgress() ?>% complete</small><?php endif ?></h2>
        <?php if (!$subtasks): ?><p><em>No subtasks</em></p><?php endif ?>
        <ul>
        <?php foreach ($subtasks as $child): ?>
            <li><?= e($child['title']) ?><strong><?= $child['is_completed'] ? 'Completed' : 'Open' ?></strong></li>
        <?php endforeach ?>
        </ul>
    </section>
    <section class="panel">
        <h2>Status history</h2>
        <?php if (!$history): ?><p><em>No status changes recorded.</em></p><?php endif ?>
        <ul>
        <?php foreach ($history as $event): ?>
            <li><span><?= e($event['previous_name'] ?? 'Created') ?> &rarr; <?= e($event['new_name']) ?></span>
                <?= displayTime($event['changed_at']) ?></li>
        <?php endforeach ?>
        </ul>
    </section>
</div>
<?php include __DIR__ . '/../app/templates/footer.php'; ?>
