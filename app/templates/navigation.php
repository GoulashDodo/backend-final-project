<aside class="sidebar">
    <a class="brand" href="index.php"><span aria-hidden="true"></span>Task Manager</a>
    <nav aria-label="Main">
        <a href="index.php" <?= ($page ?? '') === 'dashboard' ? 'aria-current="page"' : '' ?>>
            <svg width="17" height="17" aria-hidden="true"><path d="M1 1h6v6H1zM10 1h6v6h-6zM1 10h6v6H1zM10 10h6v6h-6z"/></svg>
            Dashboard
        </a>
        <a href="tasks.php" <?= ($page ?? '') === 'tasks' && empty($categoryId) ? 'aria-current="page"' : '' ?>>
            <svg width="17" height="17" aria-hidden="true"><path d="M1 3h2m3 0h10M1 8h2m3 0h10M1 13h2m3 0h10"/></svg>
            All tasks
        </a>
        <a href="create_task.php" <?= ($page ?? '') === 'create' ? 'aria-current="page"' : '' ?>>+ New Task</a>
        <?php foreach (['today', 'calendar', 'categories', 'tags', 'archive', 'statistics'] as $section): ?>
            <a href="<?= $section ?>.php" <?= ($page ?? '') === $section ? 'aria-current="page"' : '' ?>>
                <?= ucfirst($section) ?>
            </a>
        <?php endforeach ?>
    </nav>
    <nav class="categories" aria-label="Categories">
        <strong>Categories</strong>
        <?php foreach ($categories as $item): ?>
            <a href="tasks.php?category=<?= $item->id ?>" <?= ($categoryId ?? null) === $item->id ? 'aria-current="page"' : '' ?>>
                <span class="dot" style="--dot:<?= swatch($item->color) ?>"></span><?= e($item->name) ?>
            </a>
        <?php endforeach ?>
    </nav>
</aside>
