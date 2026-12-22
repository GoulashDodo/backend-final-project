<?php
require_once __DIR__ . '/validation.php';

const TASK_SORTS = [
    'created' => 'Creation date', 'due' => 'Due date', 'title' => 'Title',
    'priority' => 'Priority', 'difficulty' => 'Difficulty', 'status' => 'Status',
];
const TASK_DIRECTIONS = ['desc' => 'Descending', 'asc' => 'Ascending'];
const TASK_SIZES = [10 => '10', 20 => '20', 50 => '50'];

function boardFilters(array $input, array $choices, string $prefix = ''): array
{
    $keys = [$prefix . 'category', $prefix . 'priority'];
    return taskFilters(array_intersect_key($input, array_flip($keys)), $choices, $prefix);
}

// Validate GET and the list context returned by inline POST forms identically.
function taskFilters(array $input, array $choices, string $prefix = '', string $dateField = 'due'): array
{
    $filters = [];
    foreach (['category', 'status', 'priority', 'difficulty', 'tag', 'page'] as $key) {
        $raw = $input[$prefix . $key] ?? '';
        if ($raw === '' && $key !== 'page') {
            continue;
        }
        if (!isset($input[$prefix . $key])) {
            continue;
        }
        $id = positiveId($raw);
        $lookup = $key === 'tag' ? 'tags' : $key;
        if (!$id || ($key !== 'page' && !isset($choices[$lookup][$id]))) {
            pageError(400, "Invalid $key.");
        }
        $filters[$key] = $id;
    }
    foreach (['sort' => TASK_SORTS, 'direction' => TASK_DIRECTIONS, 'size' => TASK_SIZES] as $key => $allowed) {
        if (isset($input[$prefix . $key])) {
            $value = $input[$prefix . $key];
            if (!is_string($value) || !isset($allowed[$value])) {
                pageError(400, "Invalid $key.");
            }
            $filters[$key] = $key === 'size' ? (int) $value : $value;
        }
    }
    $search = $input[$prefix . 'q'] ?? '';
    if (!is_string($search) || !preg_match('/^[^\x00-\x1f]{0,255}$/uD', $search)) {
        pageError(400, 'Use up to 255 characters in your search.');
    }
    if (trim($search) !== '') {
        $filters['q'] = trim($search);
    }
    foreach (['from', 'to'] as $key) {
        $date = $input[$prefix . $key] ?? '';
        if ($date !== '') {
            if (!is_string($date) || !validDate($date)) {
                pageError(400, "Invalid $dateField date.");
            }
            $filters[$key] = $date;
        }
    }
    if (isset($filters['from'], $filters['to']) && $filters['from'] > $filters['to']) {
        pageError(400, "The $dateField date range must start on or before its end.");
    }
    return $filters;
}
