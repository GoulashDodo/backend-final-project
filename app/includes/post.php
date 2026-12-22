<?php
// Action responses are one directory below the public pages.
const ACTION_REQUEST = true;
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/validation.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    pageError(405, 'Submit this action using the form.');
}
$token = $_POST['csrf'] ?? null;
if (!is_string($token) || !hash_equals(csrfToken(), $token)) {
    pageError(403, 'Your form has expired. Reload the page and try again.');
}

function postId(string $key): int
{
    return positiveId($_POST[$key] ?? null) ?? pageError(400, 'Invalid identifier.');
}

function redirectAfterSave(string $path, string $message): never
{
    flash($message);
    header('Location: ../' . $path, true, 303);
    exit;
}
