<?php
require_once __DIR__ . '/../../app/includes/post.php';
$id = postId('id');
$action = $_POST['action'] ?? '';
if (!in_array($action, ['add', 'rename', 'complete', 'reopen', 'delete'], true)) {
    pageError(400, 'Invalid subtask action.');
}
$child = $action === 'add' ? null : postId('child');
$text = null;
if (in_array($action, ['add', 'rename'], true)) {
    $text = $_POST['title'] ?? null;
    if ($error = titleError($text)) {
        $task = $repository->find($id) ?? pageError(404, 'The task no longer exists.');
        $subtasks = $repository->subtasks($id);
        if ($child !== null && !in_array($child, array_column($subtasks, 'subtask_id'), true)) {
            pageError(404, 'The subtask does not belong to this task.');
        }
        http_response_code(422);
        $title = 'Check subtask title';
        $invalidChild = $child;
        $submittedTitle = is_string($text) ? $text : '';
        include __DIR__ . '/../../app/templates/header.php';
        echo '<p role="alert">' . e($error) . '</p>';
        include __DIR__ . '/../../app/templates/subtasks.php';
        echo '<a href="task.php?id=' . $id . '">Back to task</a>';
        include __DIR__ . '/../../app/templates/footer.php';
        exit;
    }
    $text = trim($text);
}
$repository->changeSubtask($id, $child, $action, $text);
redirectAfterSave("task.php?id=$id#subtasks", 'Subtasks updated.');
