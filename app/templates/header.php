<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <?php if (defined('ACTION_REQUEST')): ?><base href="../"><?php endif ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | Task Manager</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <?php
    $stylesheet = match ($page ?? '') {
        'categories', 'tags' => 'classifications',
        'tasks', 'calendar', 'statistics' => $page,
        default => null,
    };
    if ($stylesheet): ?>
        <link rel="stylesheet" href="assets/css/<?= $stylesheet ?>.css">
    <?php endif ?>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<?php include __DIR__ . '/navigation.php'; ?>
<div class="workspace">
<main id="main">
    <header class="heading">
        <h1><?= e($title) ?></h1>
        <?= displayTime(date('Y-m-d')) ?>
    </header>
    <?php if ($notice = takeFlash()): ?>
        <p role="status"><?= e($notice) ?></p>
    <?php endif ?>
