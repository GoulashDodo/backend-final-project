<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
require_once __DIR__ . '/../app/includes/validation.php';
$due = $_GET['due'] ?? null;
if ($due !== null && (!is_string($due) || !validDate($due))) {
    pageError(400, 'Choose a valid calendar deadline.');
}
$today = date('Y-m-d');
$choices = $repository->choices();
if (!$choices['category']) {
    $title = 'New task';
    $page = 'create';
    include __DIR__ . '/../app/templates/header.php';
    echo '<p>Every task needs a category. <a href="categories.php">Create a category</a> before adding your first task.</p>';
    include __DIR__ . '/../app/templates/footer.php';
    exit;
}
$id = null;
$errors = [];
$values = [
    'title' => '', 'description' => '', 'tags' => [],
    'start' => $due === null ? $today : min($today, $due), 'due' => $due,
];
$general = array_search('General', $choices['category'], true);
$values['category'] = $general === false ? array_key_first($choices['category']) : $general;
foreach (['priority' => 'Medium', 'difficulty' => 'Medium', 'status' => 'Pending'] as $name => $default) {
    $values[$name] = array_search($default, $choices[$name], true);
}
include __DIR__ . '/../app/templates/task_form.php';
