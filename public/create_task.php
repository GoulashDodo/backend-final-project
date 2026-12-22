<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
require_once __DIR__ . '/../app/includes/validation.php';
$due = $_GET['due'] ?? null;
if ($due !== null && (!is_string($due) || !validDate($due))) {
    pageError(400, 'Choose a valid calendar deadline.');
}
$today = date('Y-m-d');
$choices = $repository->choices();
$id = null;
$errors = [];
$values = [
    'title' => '', 'description' => '', 'tags' => [],
    'start' => $due === null ? $today : min($today, $due), 'due' => $due,
];
foreach (['category' => 'General', 'priority' => 'Medium', 'difficulty' => 'Medium', 'status' => 'Pending'] as $name => $default) {
    $values[$name] = array_search($default, $choices[$name], true);
}
include __DIR__ . '/../app/templates/task_form.php';
