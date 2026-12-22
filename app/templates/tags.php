<?php if (!$task->getTags()): ?><em>No tags</em><?php endif ?>
<?php foreach ($task->getTags() as $tag): ?>
    <span class="tag" style="--dot:<?= swatch($tag->color) ?>"><?= e($tag->name) ?></span>
<?php endforeach ?>
