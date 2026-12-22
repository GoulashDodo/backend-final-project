<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
$categoryId = requestId('category', $categories);
$statusId = requestId('status', $statuses);
$tasks = $repository->listTasks($categoryId, $statusId);
$title = 'Task list';
$page = 'tasks';
include __DIR__ . '/../app/templates/header.php';
?>
<form method="get" action="tasks.php">
    <?php foreach (['category' => $categories, 'status' => $statuses] as $name => $choices): ?>
        <label><?= ucfirst($name) ?>
            <select name="<?= $name ?>">
                <option value="">All</option>
                <?php foreach ($choices as $choice): ?>
                    <option value="<?= $choice->id ?>" <?= ($name === 'category' ? $categoryId : $statusId) === $choice->id ? 'selected' : '' ?>>
                        <?= e($choice->name) ?>
                    </option>
                <?php endforeach ?>
            </select>
        </label>
    <?php endforeach ?>
    <button>Apply filters</button>
    <a href="tasks.php">Clear</a>
</form>
<table>
    <caption>Non-archived tasks (<?= count($tasks) ?>)</caption>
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
            <td data-label="Status" class="s<?= $task->status->id ?>"><?= e($task->status->name) ?></td>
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
<?php include __DIR__ . '/../app/templates/footer.php'; ?>
