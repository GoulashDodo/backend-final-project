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
$title = 'Task list';
$page = 'tasks';
include __DIR__ . '/../app/templates/header.php';
?>
<form method="get" action="tasks.php" class="task-filters">
    <label>Search title or description
        <input type="search" name="q" maxlength="255" value="<?= e($filters['q'] ?? '') ?>">
    </label>
    <?php foreach (['category', 'status', 'priority', 'difficulty', 'tag'] as $name): ?>
        <label><?= ucfirst($name) ?>
            <select name="<?= $name ?>">
                <option value="">All</option>
                <?php foreach ($choices[$name === 'tag' ? 'tags' : $name] as $id => $label): ?>
                    <option value="<?= (int) $id ?>" <?= ($filters[$name] ?? null) === $id ? 'selected' : '' ?>>
                        <?= e($label) ?>
                    </option>
                <?php endforeach ?>
            </select>
        </label>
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
    <div class="actions">
        <button>Apply filters</button>
        <a href="tasks.php">Reset</a>
    </div>
</form>
<table>
    <caption>Matching non-archived tasks (<?= $result['total'] ?>)</caption>
    <thead><tr>
        <?php foreach (['ID','Task and tags','Category','Priority','Status','Difficulty','Due date','Subtasks'] as $column): ?>
            <th scope="col"><?= $column ?></th>
        <?php endforeach ?>
    </tr></thead>
    <tbody>
    <?php foreach ($tasks as $task): ?>
        <tr>
            <td data-label="ID">#<?= $task->id ?></td>
            <th scope="row"><a href="task.php?id=<?= $task->id ?>"><?= e($task->title) ?></a>
                <div><?php include __DIR__ . '/../app/templates/tags.php'; ?></div>
            </th>
            <td data-label="Category"><?= e($task->category->name) ?></td>
            <td data-label="Priority" class="p<?= $task->priority->id ?>"><?= e($task->priority->name) ?></td>
            <td data-label="Status"><?php include __DIR__ . '/../app/templates/status_form.php'; ?></td>
            <td data-label="Difficulty"><?= e($task->difficulty->name) ?></td>
            <td data-label="Due date" class="<?= $task->isOverdue() ? 'late' : '' ?>">
                <?= $task->hasDueDate() ? displayTime($task->due) : 'No deadline' ?>
                <?= $task->isOverdue() ? '<small>Overdue</small>' : '' ?>
            </td>
            <td data-label="Subtasks"><?= $task->subtaskCount ? $task->getSubtaskProgress() . '%' : 'None' ?></td>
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
