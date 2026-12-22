<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
require_once __DIR__ . '/../app/includes/task_filters.php';

$choices = $repository->choices();
$filters = boardFilters($_GET, $choices);
$tasks = $repository->boardTasks($filters);
$columns = array_fill_keys(array_keys($statuses), []);
foreach ($tasks as $task) {
    $columns[$task->status->id][] = $task;
}
$quickMoves = [
    Status::PENDING => ['Start', Status::IN_PROGRESS],
    Status::IN_PROGRESS => ['Complete', Status::COMPLETED],
    Status::COMPLETED => ['Reopen', Status::IN_PROGRESS],
    Status::CANCELLED => ['Reopen', Status::PENDING],
];
$title = 'Task board';
$page = 'board';
include __DIR__ . '/../app/templates/header.php';
include __DIR__ . '/../app/templates/task_views.php';
?>
<form class="task-filters board-filters" method="get" action="board.php">
    <?php foreach (['category', 'priority'] as $name): ?>
        <?php include __DIR__ . '/../app/templates/filter_select.php'; ?>
    <?php endforeach ?>
    <div class="actions"><button>Apply</button> <a href="board.php">Reset</a></div>
</form>
<?php if (!$tasks): ?><p>No non-archived tasks match this view.</p><?php endif ?>
<div class="board">
    <?php foreach ([Status::PENDING, Status::IN_PROGRESS, Status::COMPLETED] as $columnId): ?>
        <section class="panel lane s<?= $columnId ?>">
            <h2><?= e($statuses[$columnId]->name) ?> <small><?= count($columns[$columnId]) ?></small></h2>
            <?php foreach ($columns[$columnId] as $task): ?>
                <?php include __DIR__ . '/../app/templates/board_card.php'; ?>
            <?php endforeach ?>
        </section>
    <?php endforeach ?>
</div>
<details class="panel cancelled" <?= ($_GET['cancelled'] ?? '') === '1' ? 'open' : '' ?>>
    <summary>Cancelled (<?= count($columns[Status::CANCELLED]) ?>)</summary>
    <div class="board">
        <?php foreach ($columns[Status::CANCELLED] as $task): ?>
            <?php include __DIR__ . '/../app/templates/board_card.php'; ?>
        <?php endforeach ?>
    </div>
</details>
<?php include __DIR__ . '/../app/templates/footer.php'; ?>
