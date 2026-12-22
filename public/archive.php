<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
$title = 'Archive';
$page = 'archive';
$tasks = $repository->archived();
include __DIR__ . '/../app/templates/header.php';
?>
<section class="panel">
    <h2>Archived tasks (<?= count($tasks) ?>)</h2>
    <?php if (!$tasks): ?><p>No archived tasks.</p><?php endif ?>
    <ul>
        <?php foreach ($tasks as $task): ?>
            <li>
                <a href="task.php?id=<?= $task->id ?>"><?= e($task->title) ?></a>
                <span><?= e($task->status->name) ?></span>
                <?= displayTime($task->archived) ?>
                <?php include __DIR__ . '/../app/templates/archive_form.php'; ?>
            </li>
        <?php endforeach ?>
    </ul>
</section>
<?php include __DIR__ . '/../app/templates/footer.php'; ?>
