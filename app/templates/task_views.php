<?php
$shared = array_intersect_key($filters, ['category' => true, 'priority' => true]);
$query = $shared ? '?' . e(http_build_query($shared)) : '';
?>
<nav class="task-views" aria-label="Task view">
    <a href="tasks.php<?= $query ?>" <?= $page === 'tasks' ? 'aria-current="page"' : '' ?>>List</a>
    <a href="board.php<?= $query ?>" <?= $page === 'board' ? 'aria-current="page"' : '' ?>>Board</a>
</nav>
