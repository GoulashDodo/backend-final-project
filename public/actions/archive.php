<?php
require_once __DIR__ . '/../../app/includes/post.php';
$id = postId('id');
$action = $_POST['action'] ?? '';
if (!in_array($action, ['archive', 'restore'], true)) {
    pageError(400, 'Invalid archive action.');
}
$repository->setArchived($id, $action === 'archive');
if ($action === 'archive') {
    redirectAfterSave('archive.php', 'Task archived.');
}
redirectAfterSave("task.php?id=$id", 'Task restored.');
