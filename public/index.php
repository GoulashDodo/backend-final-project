<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
require_once __DIR__ . '/../app/includes/charts.php';
$statistics = new StatisticsRepository($db);
$summary = $statistics->summary();
$deadlines = $statistics->deadlines();
$distribution = [];
foreach ($statuses as $status) {
    $distribution[$status->name] = $summary['counts'][$status->id] ?? 0;
}
$deadlines = array_filter($deadlines);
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
        <a class="late" href="<?= isset($deadlines['Overdue']) ? '#overdue' : 'today.php' ?>">Overdue<strong><?= count($deadlines['Overdue'] ?? []) ?></strong></a>
    </div>
    <div class="completion">
        <strong><?= $summary['completed'] ?> of <?= $summary['total'] ?> tasks completed</strong>
        <progress aria-label="Completion" max="100" value="<?= $summary['percent'] ?>"></progress>
        <small><?= $summary['percent'] ?>%</small>
    </div>
</section>
<?php if (!$summary['total']): ?>
    <p>No non-archived tasks. <a href="create_task.php">Create a task</a></p>
<?php else: ?>
<div class="columns">
    <section class="panel">
        <h2>Deadlines <small>Open tasks</small></h2>
        <?php if (!$deadlines): ?><p>No overdue tasks or deadlines in the next 14 days.</p><?php endif ?>
        <?php foreach ($deadlines as $label => $rows): ?>
            <h3 <?= $label === 'Overdue' ? 'id="overdue" class="late"' : '' ?>>
                <?= e($label) ?> <?= $label === 'Upcoming deadlines' ? '· 14 days' : '' ?>
            </h3>

            <ul>
            <?php foreach ($rows as $row): ?>
                <li><a href="task.php?id=<?= (int) $row['task_id'] ?>"><?= e($row['task_title']) ?></a>
                    <?= displayTime($row['due_date']) ?></li>
            <?php endforeach ?>
            </ul>
        <?php endforeach ?>
    </section>
    <section class="panel">
        <h2>Task status <a href="statistics.php">Statistics &rarr;</a></h2>
        <?php renderChart('Status', $distribution); ?>
    </section>
</div>
<?php endif ?>
<?php include __DIR__ . '/../app/templates/footer.php'; ?>
