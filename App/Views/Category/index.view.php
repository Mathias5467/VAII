<?php
/** @var \App\Models\Category[] $categories */
?>

<div class="page-head">
    <h1 class="page-title">Kategórie techniky</h1>
    <a href="?c=category&a=create" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Nová kategória
    </a>
</div>

<div class="card overflow-x-auto p-0">
    <table class="data-table">
        <thead>
            <tr>
                <th>Názov</th>
                <th>Popis</th>
                <th>Kusov</th>
                <th>Akcie</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $category) : ?>
                <?php $count = $category->getEquipmentCount(); ?>
                <tr>
                    <td data-label="Názov" class="font-semibold"><?= htmlspecialchars($category->getName()) ?></td>
                    <td data-label="Popis"><?= htmlspecialchars($category->getDescription()) ?></td>
                    <td data-label="Kusov"><?= $count ?></td>
                    <td data-label="Akcie">
                        <div class="flex gap-3">
                            <a href="?c=category&a=edit&id=<?= $category->getId() ?>" class="link-action">Upraviť</a>
                            <?php if ($count === 0) : ?>
                                <form action="?c=category&a=delete" method="post"
                                      onsubmit="return confirm('Naozaj chcete zmazať túto kategóriu?')">
                                    <input type="hidden" name="id" value="<?= $category->getId() ?>">
                                    <button type="submit" class="link-danger cursor-pointer">Zmazať</button>
                                </form>
                            <?php else : ?>
                                <span class="text-muted" title="Kategóriu používa technika">Zmazať</span>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($categories)) : ?>
                <tr><td colspan="4" class="text-center text-muted">Zatiaľ žiadne kategórie.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>