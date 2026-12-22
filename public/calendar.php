<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
require_once __DIR__ . '/../app/includes/validation.php';
require_once __DIR__ . '/../app/classes/CalendarRepository.php';

$month = $_GET['month'] ?? date('Y-m');
if (!is_string($month) || !validDate($month . '-01')) {
    pageError(400, 'Choose a month in YYYY-MM format.');
}
$first = new DateTimeImmutable($month . '-01');
$today = date('Y-m-d');
$calendar = new CalendarRepository($db);
$byDate = $calendar->month($first);
$title = 'Calendar';
$page = 'calendar';
include __DIR__ . '/../app/templates/header.php';
?>
<section class="panel calendar">
    <h2>
        <?= $first->format('F Y') ?>
        <span class="actions">
            <?php if ($month !== '1000-01'): ?>
                <a href="calendar.php?month=<?= $first->modify('-1 month')->format('Y-m') ?>">&larr; Previous</a>
            <?php endif ?>
            <a href="calendar.php">Current month</a>
            <?php if ($month !== '9999-12'): ?>
                <a href="calendar.php?month=<?= $first->modify('+1 month')->format('Y-m') ?>">Next &rarr;</a>
            <?php endif ?>
        </span>
    </h2>
    <p>Tasks by due date. Select + to create a task due that day.</p>
    <div class="month-grid">
        <?php foreach (['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $weekday): ?>
            <strong class="weekday"><?= $weekday ?></strong>
        <?php endforeach ?>
        <?php for ($day = 1; $day <= (int) $first->format('t'); $day++):
            $date = $first->setDate((int) $first->format('Y'), (int) $first->format('m'), $day);
            $key = $date->format('Y-m-d');
        ?>
            <section class="day" <?= $day === 1 ? 'style="grid-column:' . $first->format('N') . '"' : '' ?>>
                <h3>
                    <time datetime="<?= $key ?>" <?= $key === $today ? 'aria-current="date"' : '' ?>>
                        <span><?= $date->format('D') ?></span> <?= $day ?>
                    </time>
                    <a href="create_task.php?due=<?= $key ?>" aria-label="New task due <?= $date->format('j F Y') ?>">+</a>
                </h3>
                <?php foreach ($byDate[$key] ?? [] as $row): ?>
                    <a class="event s<?= (int) $row['status_id'] ?>" href="task.php?id=<?= (int) $row['task_id'] ?>">
                        <?= e($row['task_title']) ?>
                        <small><?= e($statuses[$row['status_id']]->name) ?></small>
                    </a>
                <?php endforeach ?>
            </section>
        <?php endfor ?>
    </div>
</section>
<?php include __DIR__ . '/../app/templates/footer.php'; ?>
