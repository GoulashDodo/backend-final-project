<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
require_once __DIR__ . '/../app/includes/task_filters.php';
require_once __DIR__ . '/../app/includes/charts.php';

$title = 'Statistics';
$page = 'statistics';
$fields = ['category', 'priority', 'status', 'difficulty'];
$choices = $repository->choices();
$input = array_intersect_key($_GET, array_flip([...$fields, 'from', 'to']));
$filters = taskFilters($input, $choices, '', 'creation');
$statistics = new StatisticsRepository($db);
if (isset($_GET['export'])) {
    if ($_GET['export'] !== 'csv') {
        pageError(400, 'Choose CSV for the export.');
    }
    $rows = $statistics->exportRows($filters);
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="tasks-' . date('Y-m-d') . '.csv"');
    header('X-Content-Type-Options: nosniff');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['ID', 'Title', 'Description', 'Category', 'Priority', 'Status', 'Difficulty',
        'Start date', 'Due date', 'Created', 'Updated', 'Completed'], ',', '"', '');
    while ($row = $rows->fetch(PDO::FETCH_NUM)) {
        foreach ($row as $key => $cell) {
            // A leading apostrophe keeps spreadsheet formulas as text.
            if (is_string($cell) && preg_match('/^(?:[\t\r\n]|[\s\p{C}]*[=+@-])/u', $cell)) {
                $row[$key] = "'" . $cell;
            }
        }
        fputcsv($output, $row, ',', '"', '');
    }
    fclose($output);
    exit;
}

$report = $statistics->report($filters);
$summary = $report['summary'];
$metrics = [
    'Total tasks' => $summary['total'],
    'Completed' => $summary['completed'],
    'Completion' => $summary['percent'] . '%',
    'Overdue' => $summary['overdue'],
    'Completed early' => $summary['early'],
    'Average completion' => $summary['hours'] === null ? '—' : $summary['hours'] . ' h',
];
include __DIR__ . '/../app/templates/header.php';
?>
<section class="report">
    <h2>Non-archived tasks</h2>
    <form method="get" action="statistics.php">
        <?php foreach (['from' => 'Created from', 'to' => 'Created through'] as $key => $label): ?>
            <label><?= $label ?><input type="date" name="<?= $key ?>" value="<?= e($filters[$key] ?? '') ?>"></label>
        <?php endforeach ?>
        <?php foreach ($fields as $field): ?>
            <label><?= ucfirst($field) ?>
                <select name="<?= $field ?>">
                    <option value="">All</option>
                    <?php foreach ($choices[$field] as $id => $name): ?>
                        <option value="<?= (int) $id ?>" <?= ($filters[$field] ?? null) === $id ? 'selected' : '' ?>><?= e($name) ?></option>
                    <?php endforeach ?>
                </select>
            </label>
        <?php endforeach ?>
        <button>Apply filters</button>
        <a href="statistics.php">Reset</a>
        <a href="statistics.php?<?= e(http_build_query($filters + ['export' => 'csv'])) ?>" download>Export CSV</a>
    </form>
    <p class="print-scope">Applied filters
        <?php if (!$filters): ?>All creation dates and classifications<?php endif ?>
        <?php foreach ($filters as $key => $value): ?>
            <span><?= e(isset($choices[$key]) ? ucfirst($key) . ' · ' . $choices[$key][$value] : 'Created ' . $key . ' ' . $value) ?></span>
        <?php endforeach ?>
    </p>
    <div class="report-totals">
        <?php foreach ($metrics as $label => $number): ?>
            <dl><dt><?= $label ?></dt><dd><?= e($number) ?></dd></dl>
        <?php endforeach ?>
    </div>
    <details class="method">
        <summary>About these statistics</summary>
        <p>Filters use the creation date of non-archived tasks. Completion divides completed tasks by all matching tasks, including cancelled ones.</p>
        <p>Early means completed before the due date. Average completion time runs from creation to completion.
            Monthly counts use actual completion dates. Reopened tasks leave those counts.</p>
        <p>Tag totals count each task once per tag. The ten most used tags are shown.</p>
        <?php if ($summary['total']): ?>
            <p>Matching tasks were created from <?= displayTime($summary['oldest']) ?> to <?= displayTime($summary['newest']) ?>.</p>
        <?php endif ?>
    </details>
    <?php if (!$summary['total']): ?>
        <p>No tasks match these filters.</p>
    <?php else: ?>
    <div class="report-grid">
        <?php foreach ($report['groups'] as $group => $counts): ?>
            <section class="panel">
                <h3><?= e($group) ?></h3>
                <?php if (!$counts): ?>
                    <p>No matching data.</p>
                <?php else: ?>
                    <?php renderChart($group, $counts, $report['colors'][$group] ?? []); ?>
                    <details class="report-data">
                        <summary>View data</summary>
                        <table aria-label="<?= e($group) ?> task counts">
                            <thead><tr><th scope="col"><?= e($group) ?></th><th scope="col">Tasks</th></tr></thead>
                            <tbody>
                            <?php foreach ($counts as $label => $count): ?>
                                <tr><th scope="row"><?= e($label) ?></th><td><?= (int) $count ?></td></tr>
                            <?php endforeach ?>
                            </tbody>
                        </table>
                    </details>
                <?php endif ?>
            </section>
        <?php endforeach ?>
    </div>
    <?php endif ?>
</section>
<?php include __DIR__ . '/../app/templates/footer.php'; ?>
