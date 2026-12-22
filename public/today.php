<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
require_once __DIR__ . '/../app/classes/CalendarRepository.php';

$calendar = new CalendarRepository($db);
$statistics = new StatisticsRepository($db);
$deadlines = $statistics->deadlines();
$weekEnd = (new DateTimeImmutable('today'))->modify('+7 days')->format('Y-m-d');
$sections = [
    'Overdue' => $deadlines['Overdue'],
    'Due today' => $deadlines['Due today'],
    'Next seven days' => array_filter($deadlines['Upcoming deadlines'], fn($row) => $row['due_date'] <= $weekEnd),
    'In progress' => $calendar->inProgress(),
];
$title = 'Today';
$page = 'today';
include __DIR__ . '/../app/templates/header.php';
?>
<div class="columns">
    <?php foreach ($sections as $label => $rows): ?>
        <section class="panel">
            <h2><?= e($label) ?> <small><?= count($rows) ?> tasks</small></h2>
            <?php if (!$rows): ?><p><em>No tasks in this group.</em></p><?php endif ?>
            <ul>
                <?php foreach ($rows as $row): ?>
                    <li>
                        <a href="task.php?id=<?= (int) $row['task_id'] ?>"><?= e($row['task_title']) ?></a>
                        <?= $row['due_date'] ? displayTime($row['due_date']) : '<em>No deadline</em>' ?>
                    </li>
                <?php endforeach ?>
            </ul>
        </section>
    <?php endforeach ?>
</div>
<?php include __DIR__ . '/../app/templates/footer.php'; ?>
