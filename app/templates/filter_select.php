<label><?= ucfirst($name) ?>
    <select name="<?= $name ?>">
        <option value="">All</option>
        <?php foreach ($choices[$name === 'tag' ? 'tags' : $name] as $id => $label): ?>
            <option value="<?= (int) $id ?>" <?= ($filters[$name] ?? null) === $id ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach ?>
    </select>
</label>
