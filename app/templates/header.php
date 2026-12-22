<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <?php if (defined('ACTION_REQUEST')): ?><base href="../"><?php endif ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | Task Manager</title>
    <link rel="icon" type="image/svg+xml" sizes="any" href="assets/images/favicon.svg">
    <link rel="stylesheet" href="assets/css/style.css">
    <?php
    $stylesheet = match ($page ?? '') {
        'categories', 'tags' => 'classifications',
        'board' => 'tasks',
        'dashboard' => 'statistics',
        'tasks', 'calendar', 'statistics' => $page,
        default => null,
    };
    if ($stylesheet): ?>
        <link rel="stylesheet" href="assets/css/<?= $stylesheet ?>.css">
    <?php endif ?>
</head>
<body>
<?php
// Fragment links on a failed POST must stay on the action page despite its base URL.
$fragmentPage = defined('ACTION_REQUEST') ? 'actions/' . rawurlencode(basename($_SERVER['SCRIPT_NAME'])) : '';
?>
<a class="skip" href="<?= $fragmentPage ?>#main">Skip to content</a>
<?php include __DIR__ . '/navigation.php'; ?>
<div class="workspace">
<main id="main" tabindex="-1">
    <header class="heading">
        <h1><?= e($title) ?></h1>
        <?= displayTime(date('Y-m-d')) ?>
    </header>
    <?php if ($notice = takeFlash()): ?>
        <p role="status"><?= e($notice) ?></p>
    <?php endif ?>
