<?php
function renderChart(string $group, array $counts, array $customColors = []): void
{
    $type = match ($group) {
        'Status' => 'doughnut',
        'Priority', 'Difficulty' => 'pie',
        'Completion month' => 'line',
        default => 'bar',
    };
    $palette = [
        'Pending' => '#d5ab61', 'In Progress' => '#79aaca',
        'Completed' => '#97ac68', 'Cancelled' => '#969d9b',
        'Low' => '#85b394', 'Medium' => '#d5ab61', 'High' => '#d08075',
        'Easy' => '#85b394', 'Hard' => '#d08075',
    ];
    $labels = array_map('strval', array_keys($counts));
    $colors = [];
    foreach ($labels as $label) {
        $colors[] = $type === 'bar' ? swatch($customColors[$label] ?? null) : ($palette[$label] ?? '#e4b66b');
    }
    $values = array_map('intval', array_values($counts));
    $series = compact('type', 'labels', 'values', 'colors');
    $height = $type === 'bar' ? max(180, 30 * count($labels) + 38) : 210;
    ?>
    <div class="chart" hidden>
        <div class="plot" style="height:<?= $height ?>px">
            <canvas aria-hidden="true" data-series="<?= e(json_encode($series, JSON_THROW_ON_ERROR)) ?>"></canvas>
        </div>
        <?php if ($type === 'pie' || $type === 'doughnut'): ?>
            <ul class="chart-key" aria-label="<?= e($group) ?> legend">
                <?php foreach ($labels as $index => $label): ?>
                    <li><span class="dot" style="--dot:<?= $colors[$index] ?>"></span><?= e($label) ?> (<?= $values[$index] ?>)</li>
                <?php endforeach ?>
            </ul>
        <?php endif ?>
    </div>
    <?php
}
