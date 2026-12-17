<?php
/** @var \App\Models\Equipment|null $equipment */
/** @var array $values */
/** @var array $errors */
/** @var \App\Models\Category[] $categories */
/** @var \App\Models\Box[] $boxes */
/** @var \Framework\Auth\AppUser $user */

$equipment = $equipment ?? null;
$readonly = $user->hasRole('admin') ? '' : 'disabled';
$statuses = \App\Models\Equipment::STATUSES;
$error = fn (string $field): string => isset($errors[$field])
    ? '<p class="field-error">' . htmlspecialchars($errors[$field]) . '</p>'
    : '';
?>

<div class="page-head">
    <h1 class="page-title"><?= $equipment ? 'Upraviť zariadenie' : 'Nové zariadenie' ?></h1>
</div>

<div class="card max-w-xl">
    <form action="?c=equipment&a=store" method="post">
        <?php if ($equipment): ?>
            <input type="hidden" name="id" value="<?= $equipment->getId() ?>">
        <?php endif; ?>

        <div class="field">
            <label for="serial_number">Sériové číslo</label>
            <input id="serial_number" type="text" name="serial_number" required maxlength="50" <?= $readonly ?>
                   value="<?= htmlspecialchars($values['serial_number']) ?>">
            <?= $error('serial_number') ?>
        </div>

        <div class="field">
            <label for="name">Názov zariadenia</label>
            <input id="name" type="text" name="name" required maxlength="100" <?= $readonly ?>
                   value="<?= htmlspecialchars($values['name']) ?>">
            <?= $error('name') ?>
        </div>

        <div class="field">
            <label for="category_id">Kategória</label>
            <select id="category_id" name="category_id" required <?= $readonly ?>>
                <option value="">Vyberte kategóriu</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category->getId() ?>" <?= $values['category_id'] === (string)$category->getId() ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category->getName()) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?= $error('category_id') ?>
        </div>

        <div class="field">
            <label for="box_id">Umiestnenie</label>
            <select id="box_id" name="box_id" <?= $readonly ?>>
                <option value="">Sklad (bez boxu)</option>
                <?php foreach ($boxes as $box): ?>
                    <option value="<?= $box->getId() ?>" <?= $values['box_id'] === (string)$box->getId() ? 'selected' : '' ?>>
                        <?= htmlspecialchars($box->getCode() . ' - ' . $box->getDescription()) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?= $error('box_id') ?>
        </div>

        <div class="field">
            <label for="status">Stav</label>
            <select id="status" name="status" required>
                <?php foreach ($statuses as $status): ?>
                    <option value="<?= $status ?>" <?= $values['status'] === $status ? 'selected' : '' ?>>
                        <?= $status ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?= $error('status') ?>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn btn-primary">Uložiť zariadenie</button>
            <a href="?c=equipment" class="btn">Zrušiť</a>
        </div>
    </form>
</div>