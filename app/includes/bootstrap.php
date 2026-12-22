<?php
ini_set('display_errors', '0');
ini_set('log_errors', '1');
date_default_timezone_set('Asia/Baku');
require_once __DIR__ . '/helpers.php';
set_exception_handler(function (Throwable $error): void {
    if ($error instanceof OutOfBoundsException) {
        pageError(404, 'The task or subtask could not be found.');
    }
    error_log(sprintf('%s [%s] at %s:%d', $error::class, $error->getCode(),
        basename($error->getFile()), $error->getLine()));
    pageError(500, 'Unable to load your tasks. Please try again later.');
});

// Isolate development sessions outside the document root.
if (PHP_SAPI === 'cli-server') {
    $directory = dirname(__DIR__, 2) . '/tmp/sessions';
    if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
        throw new RuntimeException('Session directory unavailable');
    }
    session_save_path($directory);
}
if (!session_start([
    'use_strict_mode' => true,
    'use_only_cookies' => true,
    'cookie_httponly' => true,
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'cookie_samesite' => 'Lax',
])) {
    throw new RuntimeException('Session unavailable');
}
$_SESSION['started_at'] ??= time();

require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Category.php';
require_once __DIR__ . '/../classes/Priority.php';
require_once __DIR__ . '/../classes/Difficulty.php';
require_once __DIR__ . '/../classes/Status.php';
require_once __DIR__ . '/../classes/Tag.php';
require_once __DIR__ . '/../classes/Task.php';
require_once __DIR__ . '/../classes/TaskRepository.php';
require_once __DIR__ . '/../classes/StatisticsRepository.php';

$db = Database::connect(require __DIR__ . '/../config/database.php');
$repository = new TaskRepository($db);
$categories = $repository->categories();
$statuses = $repository->statuses();
