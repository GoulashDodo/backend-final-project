<?php
require_once __DIR__ . '/../../app/includes/post.php';
$id = isset($_POST['id']) ? postId('id') : null;
if ($id !== null && !$repository->find($id)) {
    pageError(404, 'The task no longer exists.');
}
$choices = $repository->choices();
[$values, $errors] = validateTask($_POST, $choices);
if ($errors) {
    http_response_code(422);
    include __DIR__ . '/../../app/templates/task_form.php';
    exit;
}
if ($id === null) {
    $id = $repository->create($values);
    redirectAfterSave("task.php?id=$id", 'Task created.');
}
$repository->update($id, $values);
redirectAfterSave("task.php?id=$id", 'Task updated.');
