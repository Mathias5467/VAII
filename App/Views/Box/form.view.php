<?php
/** @var \App\Models\Box|null $box */
/** @var array $values */
/** @var array $errors */

$box = $box ?? null;

// funkcia pre meno pola vrati HTML s chybovou hlaskou ak pre pole existuje
// inak prazdny text, preto sa vola pod kazdym polom
$error = fn (string $field): string => isset($errors[$field])
    ? '<p class="field-error">' . htmlspecialchars($errors[$field]) . '</p>'
    : '';
?>

<div class="page-head">
    <h1 class="page-title"><?= $box ? 'Upraviť box' : 'Nový box' ?></h1>
</div>

<div class="card max-w-lg">
    <form action="?c=box&a=store" method="post">
        <?php if ($box) : ?>
            <input type="hidden" name="id" value="<?= $box->getId() ?>">
        <?php endif; ?>

        <div class="field">
            <label for="code">Kód (napr. BOX-A1)</label>
            <input id="code" type="text" name="code" required maxlength="50" pattern="[A-Za-z0-9\-]+"
                   title="Iba písmená bez diakritiky, čísla a pomlčka"
                   value="<?= htmlspecialchars($values['code']) ?>">
            <?= $error('code') ?>
        </div>

        <div class="field">
            <label for="description">Popis</label>
            <input id="description" type="text" name="description" required maxlength="255"
                   value="<?= htmlspecialchars($values['description']) ?>">
            <?= $error('description') ?>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn btn-primary">Uložiť box</button>
            <a href="?c=box" class="btn">Zrušiť</a>
        </div>
    </form>
</div>