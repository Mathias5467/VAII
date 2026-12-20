<?php
/** @var \App\Models\Category|null $category */
/** @var array $values */
/** @var array $errors */

$category = $category ?? null;
$error = fn (string $field): string => isset($errors[$field])
    ? '<p class="field-error">' . htmlspecialchars($errors[$field]) . '</p>'
    : '';
?>

<div class="page-head">
    <h1 class="page-title"><?= $category ? 'Upraviť kategóriu' : 'Nová kategória' ?></h1>
</div>

<div class="card max-w-lg">
    <form action="?c=category&a=store" method="post">
        <?php if ($category) : ?>
            <input type="hidden" name="id" value="<?= $category->getId() ?>">
        <?php endif; ?>

        <div class="field">
            <label for="name">Názov</label>
            <input id="name" type="text" name="name" required maxlength="50"
                   value="<?= htmlspecialchars($values['name']) ?>">
            <?= $error('name') ?>
        </div>

        <div class="field">
            <label for="description">Popis</label>
            <input id="description" type="text" name="description" maxlength="255"
                   value="<?= htmlspecialchars($values['description']) ?>">
            <?= $error('description') ?>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn btn-primary">Uložiť kategóriu</button>
            <a href="?c=category" class="btn">Zrušiť</a>
        </div>
    </form>
</div>