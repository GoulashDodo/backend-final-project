<?php
require_once __DIR__ . '/../../app/includes/post.php';
$id = postId('id');
if (($_POST['confirm'] ?? null) !== 'delete') {
    pageError(422, 'Confirm permanent deletion first.');
}
$repository->delete($id);
redirectAfterSave('tasks.php', 'Task permanently deleted.');
