<?php
/** @var \App\Models\Vehicle|null $vehicle */
/** @var array $values */
/** @var array $errors */

$vehicle = $vehicle ?? null;
$error = fn (string $field): string => isset($errors[$field])
    ? '<p class="field-error">' . htmlspecialchars($errors[$field]) . '</p>'
    : '';
?>

<div class="page-head">
    <h1 class="page-title"><?= $vehicle ? 'Upraviť vozidlo' : 'Nové vozidlo' ?></h1>
</div>

<div class="card max-w-lg">
    <form action="?c=vehicle&a=store" method="post">
        <?php if ($vehicle) : ?>
            <input type="hidden" name="id" value="<?= $vehicle->getId() ?>">
        <?php endif; ?>

        <div class="field">
            <label for="name">Názov</label>
            <input id="name" type="text" name="name" required maxlength="100"
                   value="<?= htmlspecialchars($values['name']) ?>">
            <?= $error('name') ?>
        </div>

        <div class="field">
            <label for="capacity">Kapacita (počet boxov)</label>
            <input id="capacity" type="number" name="capacity" required min="1" max="999"
                   value="<?= htmlspecialchars($values['capacity']) ?>">
            <?= $error('capacity') ?>
        </div>

        <div class="field">
            <label for="status">Stav</label>
            <select id="status" name="status" required>
                <?php foreach (\App\Models\Vehicle::STATUSES as $status) : ?>
                    <option value="<?= $status ?>" <?= $values['status'] === $status ? 'selected' : '' ?>><?= $status ?></option>
                <?php endforeach; ?>
            </select>
            <?= $error('status') ?>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn btn-primary">Uložiť vozidlo</button>
            <a href="?c=vehicle" class="btn">Zrušiť</a>
        </div>
    </form>
</div>