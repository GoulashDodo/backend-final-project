<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
$choices = $repository->choices();
$id = null;
$errors = [];
$values = [
    'title' => '', 'description' => '', 'tags' => [],
    'start' => date('Y-m-d'), 'due' => null,
];
foreach (['category' => 'General', 'priority' => 'Medium', 'difficulty' => 'Medium', 'status' => 'Pending'] as $name => $default) {
    $values[$name] = array_search($default, $choices[$name], true);
}
include __DIR__ . '/../app/templates/task_form.php';
