<?php
/** @var \App\Models\Equipment|null $equipment */
/** @var \App\Models\Category[] $categories */
/** @var \App\Models\Box[] $boxes */
/** @var \Framework\Auth\AppUser $user */

$equipment = $equipment ?? null;
$readonly = $user->hasRole('admin') ? '' : 'disabled';
$statuses = \App\Models\Equipment::STATUSES;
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
            <input id="serial_number" type="text" name="serial_number" required <?= $readonly ?>
                   value="<?= $equipment ? htmlspecialchars($equipment->getSerialNumber()) : '' ?>">
        </div>

        <div class="field">
            <label for="name">Názov zariadenia</label>
            <input id="name" type="text" name="name" required <?= $readonly ?>
                   value="<?= $equipment ? htmlspecialchars($equipment->getName()) : '' ?>">
        </div>

        <div class="field">
            <label for="category_id">Kategória</label>
            <select id="category_id" name="category_id" <?= $readonly ?>>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category->getId() ?>" <?= $equipment && $equipment->getCategoryId() === $category->getId() ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category->getName()) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="field">
            <label for="box_id">Umiestnenie</label>
            <select id="box_id" name="box_id" <?= $readonly ?>>
                <option value="">Sklad (bez boxu)</option>
                <?php foreach ($boxes as $box): ?>
                    <option value="<?= $box->getId() ?>" <?= $equipment && $equipment->getBoxId() === $box->getId() ? 'selected' : '' ?>>
                        <?= htmlspecialchars($box->getCode() . ' – ' . $box->getDescription()) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="field">
            <label for="status">Stav</label>
            <select id="status" name="status">
                <?php foreach ($statuses as $status): ?>
                    <option value="<?= $status ?>" <?= $equipment && $equipment->getStatus() === $status ? 'selected' : '' ?>>
                        <?= $status ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn btn-primary">Uložiť zariadenie</button>
            <a href="?c=equipment" class="btn">Zrušiť</a>
        </div>
    </form>
</div>