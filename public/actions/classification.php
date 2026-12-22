<?php
require_once __DIR__ . '/../../app/includes/post.php';
require_once __DIR__ . '/../../app/classes/ClassificationRepository.php';

$kind = $_POST['kind'] ?? null;
$action = $_POST['action'] ?? null;
if (!in_array($kind, ['category', 'tag'], true) || !in_array($action, ['create', 'edit', 'delete'], true)) {
    pageError(400, 'Invalid classification action.');
}
$id = $action === 'create' ? null : postId('id');
$labels = new ClassificationRepository($db, $kind);
$target = $kind === 'category' ? 'categories.php' : 'tags.php';

try {
    if ($action === 'delete') {
        $labels->delete($id);
        redirectAfterSave($target, ucfirst($kind) . ' deleted.');
    }
    $name = $_POST['name'] ?? '';
    $name = is_string($name) ? trim($name) : '';
    $color = $_POST['color'] ?? '';
    $error = '';
    if (!preg_match('/\A[^\p{Cc}]{1,50}\z/u', $name) || !preg_match('/\S/u', $name)) {
        $error = 'Enter a name with 1 to 50 characters.';
    } elseif (!is_string($color) || ($color !== '' && !preg_match('/^#[a-f0-9]{6}$/iD', $color))) {
        $error = 'Choose a valid six-digit hexadecimal color.';
    } elseif (isset($_POST['neutral']) && $_POST['neutral'] !== '1') {
        $error = 'Invalid color setting.';
    } else {
        $labels->save($id, $name, $color === '' || isset($_POST['neutral']) ? null : strtoupper($color));
        redirectAfterSave($target, ucfirst($kind) . ($id ? ' updated.' : ' created.'));
    }
} catch (PDOException $exception) {
    // UNIQUE and RESTRICT are authoritative even for concurrent submissions.
    $error = match ($exception->errorInfo[1] ?? null) {
        1062 => "A $kind with this name already exists.",
        1451 => 'Reassign all tasks, including archived tasks, before deleting this category.',
        default => throw $exception,
    };
} catch (OutOfBoundsException $exception) {
    pageError(404, "This $kind no longer exists.");
}

http_response_code($action === 'delete' ? 409 : 422);
include __DIR__ . '/../../app/templates/classifications.php';
