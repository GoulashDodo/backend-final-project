<?php
$title = $id ? "Edit task #$id" : 'New task';
$page = $id ? 'edit' : 'create';
include __DIR__ . '/header.php';
?>
<form method="post" action="actions/save_task.php" class="editor panel">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <?php if ($id): ?><input type="hidden" name="id" value="<?= $id ?>"><?php endif ?>
    <?php if ($errors): ?>
        <div role="alert">
            <strong>Check the following fields</strong>
            <?php foreach ($errors as $field => $error): ?>
                <div id="<?= e($field) ?>-error"><a href="<?= $fragmentPage ?>#<?= e($field) ?>"><?= e(ucfirst($field)) ?></a> — <?= e($error) ?></div>
            <?php endforeach ?>
        </div>
    <?php endif ?>
    <fieldset>
        <legend>Task information</legend>
        <label>Title
            <input id="title" type="text" name="title" required maxlength="100" value="<?= e($values['title']) ?>"
                <?= fieldFeedback($errors, 'title') ?>>
        </label>
        <label>Description (optional)
            <textarea id="description" name="description" rows="4" <?= fieldFeedback($errors, 'description') ?>><?= e($values['description'] ?? '') ?></textarea>
        </label>
        <div class="fields">
            <?php foreach (['start' => 'Start date', 'due' => 'Due date (optional)'] as $key => $label): ?>
                <label><?= $label ?>
                    <input type="date" id="<?= $key ?>" name="<?= $key ?>" <?= $key === 'start' ? 'required' : '' ?>
                        value="<?= e($values[$key] ?? '') ?>" <?= fieldFeedback($errors, $key) ?>>
                </label>
            <?php endforeach ?>
        </div>
    </fieldset>
    <fieldset>
        <legend>Classification</legend>
        <div class="fields">
        <?php foreach (['category','priority','status'] as $key): ?>
            <label><?= ucfirst($key) ?>
                <select required id="<?= $key ?>" name="<?= $key ?>" <?= fieldFeedback($errors, $key) ?>>
                    <option value="">Choose <?= $key ?></option>
                    <?php foreach ($choices[$key] as $keyId => $label): ?>
                        <option value="<?= (int) $keyId ?>" <?= $values[$key] === $keyId ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach ?>
                </select>
            </label>
        <?php endforeach ?>
        </div>
    </fieldset>
    <fieldset class="options" id="difficulty" tabindex="-1">
        <legend>Difficulty</legend>
        <?php foreach ($choices['difficulty'] as $keyId => $label): ?>
            <label><input type="radio" required name="difficulty" value="<?= (int) $keyId ?>" <?= fieldFeedback($errors, 'difficulty') ?>
                <?= $values['difficulty'] === $keyId ? 'checked' : '' ?>> <?= e($label) ?></label>
        <?php endforeach ?>
    </fieldset>
    <fieldset class="options" id="tags" tabindex="-1">
        <legend>Tags (optional)</legend>
        <?php foreach ($choices['tags'] as $keyId => $label): ?>
            <label><input type="checkbox" name="tags[]" value="<?= (int) $keyId ?>" <?= fieldFeedback($errors, 'tags') ?>
                <?= in_array($keyId, $values['tags'], true) ? 'checked' : '' ?>> <?= e($label) ?></label>
        <?php endforeach ?>
        <?php if (!$choices['tags']): ?><em>No tags available</em><?php endif ?>
    </fieldset>
    <div class="actions">
        <button type="submit"><?= $id ? 'Save changes' : 'Create task' ?></button>
        <a href="<?= $id ? 'task.php?id=' . $id : 'tasks.php' ?>">Cancel</a>
    </div>
</form>
<?php include __DIR__ . '/footer.php'; ?>
