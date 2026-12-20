<?php
/** @var string $type */
/** @var array $config */
/** @var array $values */
/** @var array $errors */
/** @var array $targets */

$error = fn (string $field): string => isset($errors[$field])
    ? '<p class="field-error">' . htmlspecialchars($errors[$field]) . '</p>'
    : '';
?>

<div class="page-head">
    <h1 class="page-title">Nový záznam servisu: <?= htmlspecialchars(mb_strtolower($config['label'])) ?></h1>
</div>

<div class="card max-w-xl">
    <form action="?c=service&a=store" method="post">
        <input type="hidden" name="type" value="<?= $type ?>">

        <div class="field">
            <label for="target_id">Položka</label>
            <select id="target_id" name="target_id" required>
                <option value="">Vyberte</option>
                <?php foreach ($targets as $target) : ?>
                    <option value="<?= $target->getId() ?>" <?= $values['target_id'] === (string)$target->getId() ? 'selected' : '' ?>>
                        <?= htmlspecialchars($target->getName()) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?= $error('target_id') ?>
        </div>

        <div class="field">
            <label for="description">Popis závady alebo práce</label>
            <input id="description" type="text" name="description" required maxlength="255"
                   value="<?= htmlspecialchars($values['description']) ?>">
            <?= $error('description') ?>
        </div>

        <div class="field">
            <label for="date_from">Začiatok servisu</label>
            <input id="date_from" type="date" name="date_from" required
                   value="<?= htmlspecialchars($values['date_from']) ?>">
            <?= $error('date_from') ?>
        </div>

        <div class="field">
            <label for="cost">Náklady v € (nepovinné)</label>
            <input id="cost" type="text" name="cost" inputmode="decimal" pattern="\d{1,8}([.,]\d{1,2})?"
                   title="Číslo, napr. 120,50" value="<?= htmlspecialchars($values['cost']) ?>">
            <?= $error('cost') ?>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn btn-primary">Uložiť záznam</button>
            <a href="?c=service&type=<?= $type ?>" class="btn">Zrušiť</a>
        </div>
    </form>
</div>