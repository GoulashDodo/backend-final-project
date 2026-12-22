<?php
require_once __DIR__ . '/../../app/includes/post.php';
$id = postId('id');
$status = postId('status');
if (!isset($statuses[$status])) {
    pageError(422, 'Choose an existing status.');
}
$destination = $_POST['return'] ?? 'details';
if (!in_array($destination, ['list', 'details'], true)) {
    pageError(400, 'Invalid return page.');
}
$path = "task.php?id=$id";
if ($destination === 'list') {
    $filters = [];
    foreach (['category' => $categories, 'status' => $statuses] as $name => $options) {
        $key = 'filter_' . $name;
        if (isset($_POST[$key])) {
            $filter = postId($key);
            if (!isset($options[$filter])) {
                pageError(400, 'Invalid list filter.');
            }
            $filters[$name] = $filter;
        }
    }
    $path = 'tasks.php' . ($filters ? '?' . http_build_query($filters) : '');
}
$repository->updateStatus($id, $status);
redirectAfterSave($path, 'Status saved.');
