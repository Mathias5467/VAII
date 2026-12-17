<?php
/** @var \App\Models\Box|null $box */

$box = $box ?? null;
?>

<div class="page-head">
    <h1 class="page-title"><?= $box ? 'Upraviť box' : 'Nový box' ?></h1>
</div>

<div class="card max-w-lg">
    <form action="?c=box&a=store" method="post">
        <?php if ($box): ?>
            <input type="hidden" name="id" value="<?= $box->getId() ?>">
        <?php endif; ?>

        <div class="field">
            <label for="code">Kód (napr. BOX-A1)</label>
            <input id="code" type="text" name="code" required
                   value="<?= $box ? htmlspecialchars($box->getCode()) : '' ?>">
        </div>

        <div class="field">
            <label for="description">Popis</label>
            <input id="description" type="text" name="description" required
                   value="<?= $box ? htmlspecialchars($box->getDescription()) : '' ?>">
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn btn-primary">Uložiť box</button>
            <a href="?c=box" class="btn">Zrušiť</a>
        </div>
    </form>
</div>