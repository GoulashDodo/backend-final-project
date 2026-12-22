<?php
require_once __DIR__ . '/../classes/ClassificationRepository.php';
$page = $kind === 'category' ? 'categories' : 'tags';
$title = ucfirst($page);
$items = (new ClassificationRepository($db, $kind))->withCounts();
include __DIR__ . '/header.php';
?>
<?php if (!empty($error)): ?><p role="alert"><?= e($error) ?></p><?php endif ?>
<section class="panel classifications">
    <h2>New <?= $kind ?></h2>
    <?php $label = null; include __DIR__ . '/classification_form.php'; ?>
</section>
<section class="panel classifications">
    <h2><?= e($title) ?> (<?= count($items) ?>)</h2>
    <p><?= $kind === 'category'
        ? 'Reassign all tasks before deleting a category.'
        : 'Deleting a tag removes its links from all tasks. The tasks remain available.' ?></p>
    <?php if (!$items): ?><p>No <?= $page ?> yet.</p><?php endif ?>
    <ul>
    <?php foreach ($items as [$label, $total, $archived]): ?>
        <li>
            <div class="classification-row">
                <strong><span class="dot" style="--dot:<?= swatch($label->color) ?>"></span> <?= e($label->name) ?></strong>
                <a href="tasks.php?<?= $kind ?>=<?= $label->id ?>" aria-label="<?= $total - $archived ?> non-archived tasks for <?= e($label->name) ?>">
                    <?= $total - $archived ?> non-archived
                </a>
                <small><?= $archived ?> archived · <?= $total ?> total</small>
            </div>
            <details <?= isset($id) && $id === $label->id ? 'open' : '' ?>>
                <summary>Edit <?= $kind ?> — <?= e($label->name) ?></summary>
                <?php include __DIR__ . '/classification_form.php'; ?>
                <?php if ($kind === 'tag' || !$total): ?>
                    <form method="post" action="actions/classification.php">
                        <input type="hidden" name="kind" value="<?= $kind ?>">
                        <input type="hidden" name="id" value="<?= $label->id ?>">
                        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                        <button class="danger" name="action" value="delete">Delete <?= e($label->name) ?></button>
                    </form>
                <?php else: ?><small>Deletion unavailable while tasks use this category.</small><?php endif ?>
            </details>
        </li>
    <?php endforeach ?>
    </ul>
</section>
<?php include __DIR__ . '/footer.php'; ?>
