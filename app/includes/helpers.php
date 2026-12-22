<?php
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function displayTime(string $date): string
{
    $format = strlen($date) > 10 ? 'd M Y, H:i' : 'd M Y';
    return '<time datetime="' . e(str_replace(' ', 'T', $date)) . '">' . date($format, strtotime($date)) . '</time>';
}

function swatch(?string $color): string
{
    return $color && preg_match('/^#[0-9a-f]{6}$/iD', $color) ? $color : '#96a59c';
}

function flash(string $message): void
{
    $_SESSION['flash'] = $message;
}

function takeFlash(): ?string
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}

function csrfToken(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function pageError(int $code, string $message): never
{
    global $categories;
    $categories ??= [];
    http_response_code($code);
    $title = $code === 404 ? 'Task not found' : 'Request unavailable';
    include __DIR__ . '/../templates/header.php';
    echo '<p>' . e($message) . '</p><a href="tasks.php">Back to task list</a>';
    include __DIR__ . '/../templates/footer.php';
    exit;
}

function requestId(string $key, ?array $options = null): ?int
{
    $value = $_GET[$key] ?? '';
    if ($options !== null && $value === '') {
        return null;
    }
    $id = is_string($value) && preg_match('/^[1-9][0-9]{0,9}$/D', $value) ? (int) $value : 0;
    if (!$id || $id > 2147483647 || ($options !== null && !isset($options[$id]))) {
        pageError(400, 'Choose a valid ' . ($key === 'id' ? 'task ID' : $key) . '.');
    }
    return $id;
}
