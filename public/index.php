<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
$statistics = new StatisticsRepository($db);
$summary = $statistics->summary();
$deadlines = $statistics->deadlines();
$recent = $statistics->recent();
$title = 'Dashboard';
$page = 'dashboard';
include __DIR__ . '/../app/templates/header.php';
?>
<section aria-label="Task status" class="summary">
    <div class="metrics">
        <a href="tasks.php">All tasks<strong><?= $summary['total'] ?></strong></a>
        <?php foreach ($statuses as $status): ?>
            <a class="s<?= $status->id ?>" href="tasks.php?status=<?= $status->id ?>">
                <?= e($status->name) ?><strong><?= $summary['counts'][$status->id] ?? 0 ?></strong>
            </a>
        <?php endforeach ?>
        <a class="late" href="#overdue">Overdue<strong><?= count($deadlines['Overdue']) ?></strong></a>
    </div>
    <div class="completion">
        <strong><?= $summary['percent'] ?>% complete</strong>
        <progress aria-label="Completion" max="100" value="<?= $summary['percent'] ?>"></progress>
        <small>Completed / all non-archived tasks, including cancelled</small>
    </div>
</section>
<div class="columns">
    <section class="panel">
        <h2>Deadlines <small>Open tasks</small></h2>
        <?php foreach ($deadlines as $label => $rows): ?>
            <h3 <?= $label === 'Overdue' ? 'id="overdue" class="late"' : '' ?>>
                <?= e($label) ?> <?= $label === 'Upcoming deadlines' ? '· 14 days' : '' ?>
            </h3>
            <?php if (!$rows): ?><p><em>No deadlines in this group.</em></p><?php endif ?>
            <ul>
            <?php foreach ($rows as $row): ?>
                <li><a href="task.php?id=<?= (int) $row['task_id'] ?>"><?= e($row['task_title']) ?></a>
                    <?= displayTime($row['due_date']) ?></li>
            <?php endforeach ?>
            </ul>
        <?php endforeach ?>
    </section>
    <section class="panel">
        <h2>Recently created <a href="tasks.php">View all &rarr;</a></h2>
        <?php if (!$recent): ?><p><em>No tasks yet.</em></p><?php endif ?>
        <ul>
        <?php foreach ($recent as $row): ?>
            <li><a href="task.php?id=<?= (int) $row['task_id'] ?>"><?= e($row['task_title']) ?></a>
                <?= displayTime(substr($row['created_at'], 0, 10)) ?></li>
        <?php endforeach ?>
        </ul>
    </section>
</div>
<?php include __DIR__ . '/../app/templates/footer.php'; ?>
