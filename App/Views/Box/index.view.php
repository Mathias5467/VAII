<?php
/** @var \App\Models\Box[] $boxes */
/** @var \Framework\Auth\AppUser $user */

$isAdmin = $user->hasRole('admin');
?>

<div class="page-head">
    <h1 class="page-title">Boxy</h1>
    <?php if ($isAdmin) : ?>
        <a href="?c=box&a=create" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Nový box
        </a>
    <?php endif; ?>
</div>

<div class="card overflow-x-auto p-0">
    <table class="data-table">
        <thead>
            <tr>
                <th>Kód</th>
                <th>Popis</th>
                <th>Obsah</th>
                <?php if ($isAdmin) :
                    ?><th>Akcie</th><?php
                endif; ?>
            </tr>
        </thead>
        <tbody>
            <!-- htmlspecialchars je ochrana pred XSS, vypise sa ako text a nespusti sa -->
            <?php foreach ($boxes as $box) : ?>
                <?php $items = $box->getEquipment(); ?>
                <tr>
                    <!-- data-label - kvoli css na mobile, kazda bunka ma popis pred hodnotou -->
                    <td data-label="Kód" class="font-mono font-semibold"><?= htmlspecialchars($box->getCode()) ?></td>
                    <td data-label="Popis"><?= htmlspecialchars($box->getDescription()) ?></td>
                    <td data-label="Obsah">
                        <?php if (empty($items)) : ?>
                            <span class="text-muted">Prázdny</span>
                        <?php else : ?>
                            <div class="flex flex-wrap gap-1">
                                <?php foreach ($items as $item) : ?>
                                    <span class="rounded bg-page px-2 py-0.5 text-xs"><?= htmlspecialchars($item->getName()) ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </td>
                    <?php if ($isAdmin) : ?>
                        <td data-label="Akcie">
                            <div class="flex gap-3">
                                <a href="?c=box&a=edit&id=<?= $box->getId() ?>" class="link-action">Upraviť</a>
                                <form action="?c=box&a=delete" method="post"
                                      onsubmit="return confirm('Naozaj chcete zmazať tento box?')">
                                    <input type="hidden" name="id" value="<?= $box->getId() ?>">
                                    <button type="submit" class="link-danger cursor-pointer">Zmazať</button>
                                </form>
                            </div>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($boxes)) : ?>
                <tr><td colspan="<?= $isAdmin ? 4 : 3 ?>" class="text-center text-muted">Zatiaľ žiadne boxy.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>