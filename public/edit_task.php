<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
$id = requestId('id');
$task = $repository->find($id) ?? pageError(404, 'The task no longer exists.');
$choices = $repository->choices();
$errors = [];
$values = [
    'title' => $task->title, 'description' => $task->description,
    'category' => $task->category->id, 'priority' => $task->priority->id,
    'status' => $task->status->id, 'difficulty' => $task->difficulty->id,
    'start' => $task->start, 'due' => $task->due, 'tags' => array_keys($task->getTags()),
];
include __DIR__ . '/../app/templates/task_form.php';
