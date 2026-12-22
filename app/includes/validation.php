<?php
function positiveId(mixed $value): ?int
{
    if (!is_string($value) || !preg_match('/^[1-9][0-9]{0,9}$/D', $value)) {
        return null;
    }
    return (int) $value <= 2147483647 ? (int) $value : null;
}

function titleError(mixed $text): ?string
{
    if (!is_string($text) || !preg_match('/\S/u', trim($text))) {
        return 'Enter a title containing text.';
    }
    $length = function_exists('mb_strlen') ? mb_strlen(trim($text), 'UTF-8') : preg_match_all('/./us', trim($text));
    return $length > 100 ? 'Use at most 100 characters for the title.' : null;
}

function validDate(string $date): bool
{
    if (!preg_match('/^([1-9]\d{3})-(\d{2})-(\d{2})$/D', $date, $parts)) {
        return false;
    }
    return checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]);
}

function validateTask(array $input, array $choices): array
{
    $errors = [];
    $values = [];
    foreach (['title', 'description', 'start', 'due'] as $key) {
        $value = $input[$key] ?? '';
        if (!is_string($value) || !preg_match('//u', $value)) {
            $errors[$key] = 'Enter a valid text value.';
            $value = '';
        }
        $values[$key] = trim($value);
    }
    if ($message = titleError($values['title'])) {
        $errors['title'] = $message;
    }
    if (strlen($values['description']) > 65535) {
        $errors['description'] = 'The description exceeds the 65,535 byte limit.';
    }
    foreach (['category', 'priority', 'status', 'difficulty'] as $key) {
        $id = positiveId($input[$key] ?? null);
        if (!isset($choices[$key][$id])) {
            $errors[$key] = "Choose a valid $key.";
        }
        $values[$key] = $id;
    }
    if (!validDate($values['start'])) {
        $errors['start'] = 'Enter a valid start date.';
    }
    if ($values['due'] !== '') {
        if (!validDate($values['due'])) {
            $errors['due'] = 'Enter a valid due date.';
        } elseif (!isset($errors['start']) && $values['due'] < $values['start']) {
            $errors['due'] = 'The due date cannot precede the start date.';
        }
    }
    $tags = $input['tags'] ?? [];
    $values['tags'] = [];
    if (!is_array($tags) || !array_is_list($tags)) {
        $errors['tags'] = 'Select tags from the available list.';
    } else {
        foreach ($tags as $raw) {
            $id = positiveId($raw);
            if (!isset($choices['tags'][$id])) {
                $errors['tags'] = 'One or more tags are invalid.';
            } else {
                $values['tags'][] = $id;
            }
        }
        $values['tags'] = array_unique($values['tags']);
    }
    foreach (['due', 'description'] as $key) {
        if ($values[$key] === '') {
            $values[$key] = null;
        }
    }
    return [$values, $errors];
}
