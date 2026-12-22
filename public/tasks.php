<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
require_once __DIR__ . '/../app/includes/task_filters.php';

$choices = $repository->choices();
$filters = taskFilters($_GET, $choices);
$categoryId = $filters['category'] ?? null;
$result = $repository->listTasks($filters);
$tasks = $result['tasks'];
$current = $result['current'];
$pages = $result['pages'];
$advanced = array_intersect_key($filters, array_flip(['priority', 'difficulty', 'tag', 'from', 'to']));
$expanded = $advanced || ($filters['sort'] ?? 'created') !== 'created'
    || ($filters['direction'] ?? 'desc') !== 'desc' || ($filters['size'] ?? 10) !== 10;
$title = 'Task list';
$page = 'tasks';
include __DIR__ . '/../app/templates/header.php';
include __DIR__ . '/../app/templates/task_views.php';
?>
<form method="get" action="tasks.php" class="task-filters">
    <label>Search title or description
        <input type="search" name="q" maxlength="255" value="<?= e($filters['q'] ?? '') ?>">
    </label>
    <?php foreach (['category', 'status'] as $name): ?>
        <?php include __DIR__ . '/../app/templates/filter_select.php'; ?>
    <?php endforeach ?>
    <div class="actions"><button>Apply</button> <a href="tasks.php">Reset</a></div>
    <details <?= $expanded ? 'open' : '' ?>>
        <summary>More filters</summary>
        <div class="extra-filters">
            <?php foreach (['priority', 'difficulty', 'tag'] as $name): ?>
                <?php include __DIR__ . '/../app/templates/filter_select.php'; ?>
            <?php endforeach ?>
            <?php foreach (['from', 'to'] as $name): ?>
                <label>Due <?= $name ?>
                    <input type="date" name="<?= $name ?>" value="<?= e($filters[$name] ?? '') ?>">
                </label>
            <?php endforeach ?>
            <?php foreach (['sort' => ['Sort by', TASK_SORTS], 'direction' => ['Direction', TASK_DIRECTIONS], 'size' => ['Per page', TASK_SIZES]] as $name => [$caption, $options]): ?>
                <label><?= $caption ?>
                    <select name="<?= $name ?>">
                        <?php foreach ($options as $key => $label): ?>
                            <option value="<?= $key ?>" <?= ($filters[$name] ?? null) === $key ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach ?>
                    </select>
                </label>
            <?php endforeach ?>
        </div>
    </details>
</form>
<table>
    <caption>Matching non-archived tasks (<?= $result['total'] ?>)</caption>
    <thead><tr>
        <?php foreach (['Task and tags','Category','Priority','Status','Difficulty','Due date','Subtasks'] as $column): ?>
            <th scope="col"><?= $column ?></th>
        <?php endforeach ?>
    </tr></thead>
    <tbody>
    <?php foreach ($tasks as $task): ?>
        <tr>
            <th scope="row"><a href="task.php?id=<?= $task->id ?>"><?= e($task->title) ?></a>
                <div><small>#<?= $task->id ?></small>
                    <?php if ($task->getTags()) include __DIR__ . '/../app/templates/tags.php'; ?>
                </div>
            </th>
            <td data-label="Category"><?= e($task->category->name) ?></td>
            <td data-label="Priority" class="p<?= $task->priority->id ?>"><?= e($task->priority->name) ?></td>
            <td data-label="Status"><?php include __DIR__ . '/../app/templates/status_form.php'; ?></td>
            <td data-label="Difficulty"><?= e($task->difficulty->name) ?></td>
            <td data-label="Due date" class="<?= $task->isOverdue() ? 'late' : '' ?>">
                <?= $task->hasDueDate() ? displayTime($task->due) : '—' ?>
                <?= $task->isOverdue() ? '<small>Overdue</small>' : '' ?>
            </td>
            <td data-label="Subtasks"><?= $task->subtaskCount ? $task->getSubtaskProgress() . '%' : '—' ?></td>
        </tr>
    <?php endforeach ?>
    </tbody>
</table>
<?php if (!$tasks): ?><p>No tasks match these filters.</p><?php endif ?>
<?php if ($pages > 1): ?>
    <nav class="task-pages" aria-label="Task pages">
        <span>Page <?= $current ?> of <?= $pages ?></span>
        <?php foreach (['First' => 1, 'Previous' => $current - 1, 'Next' => $current + 1, 'Last' => $pages] as $label => $number): ?>
            <?php if ($number >= 1 && $number <= $pages && $number !== $current): ?>
                <a href="tasks.php?<?= e(http_build_query(['page' => $number] + $filters)) ?>"><?= $label ?></a>
            <?php endif ?>
        <?php endforeach ?>
    </nav>
<?php endif ?>
<?php include __DIR__ . '/../app/templates/footer.php'; ?>
