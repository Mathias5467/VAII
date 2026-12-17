<?php
/** @var \App\Models\Equipment[] $equipment */
/** @var \Framework\Auth\AppUser $user */

$isAdmin = $user->hasRole('admin');
$inputClass = 'rounded-md border border-line-strong bg-surface px-3 py-2 text-sm focus:outline-2 focus:outline-accent';
$statusBadge = [
    'Dostupná' => 'badge-ok',
    'V servise' => 'badge-warn',
    'Poškodená' => 'badge-danger',
];
?>

<div class="page-head">
    <h1 class="page-title">Technika</h1>
    <?php if ($isAdmin): ?>
        <a href="?c=equipment&a=create" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Pridať techniku
        </a>
    <?php endif; ?>
</div>

<div id="equipment-filters" class="card mb-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-[2fr_1fr_1fr_1fr_auto]">
    <input type="text" data-filter="search" placeholder="Hľadať SN, názov alebo box..." class="<?= $inputClass ?>">
    <select data-filter="category" class="<?= $inputClass ?>"><option value="">Všetky kategórie</option></select>
    <select data-filter="status" class="<?= $inputClass ?>"><option value="">Všetky stavy</option></select>
    <select data-filter="box" class="<?= $inputClass ?>"><option value="">Všetky boxy</option></select>
    <button type="button" data-filter="reset" class="btn">Zrušiť filtre</button>
</div>

<div id="equipment-stats" class="mb-3 text-sm"></div>

<div class="card overflow-x-auto p-0">
    <table class="data-table" id="equipment-table">
        <thead>
            <tr>
                <th data-sort="serial">SN</th>
                <th data-sort="name">Zariadenie</th>
                <th data-sort="category">Kategória</th>
                <th data-sort="box">Box</th>
                <th data-sort="status">Stav</th>
                <th>Akcie</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($equipment as $item): ?>
                <?php
                $boxObj = $item->getBoxObj();
                $boxCode = $boxObj ? $boxObj->getCode() : 'Sklad';
                $categoryName = $item->getCategoryObj()?->getName() ?? '';
                $status = $item->getStatus();
                ?>
                <tr data-serial="<?= htmlspecialchars($item->getSerialNumber()) ?>"
                    data-name="<?= htmlspecialchars($item->getName()) ?>"
                    data-category="<?= htmlspecialchars($categoryName) ?>"
                    data-box="<?= htmlspecialchars($boxCode) ?>"
                    data-status="<?= htmlspecialchars($status) ?>">
                    <td data-label="SN" class="mono"><?= htmlspecialchars($item->getSerialNumber()) ?></td>
                    <td data-label="Zariadenie" class="font-semibold"><?= htmlspecialchars($item->getName()) ?></td>
                    <td data-label="Kategória"><?= htmlspecialchars($categoryName) ?></td>
                    <td data-label="Box">
                        <span class="rounded bg-page px-2 py-0.5 font-mono text-xs"><?= htmlspecialchars($boxCode) ?></span>
                    </td>
                    <td data-label="Stav">
                        <span class="badge <?= $statusBadge[$status] ?? 'badge-ok' ?>"><?= htmlspecialchars($status) ?></span>
                    </td>
                    <td data-label="Akcie">
                        <div class="flex gap-3">
                            <a href="?c=equipment&a=edit&id=<?= $item->getId() ?>" class="link-action">Upraviť</a>
                            <?php if ($isAdmin): ?>
                                <form action="?c=equipment&a=delete" method="post"
                                      onsubmit="return confirm('Naozaj chcete zmazať toto zariadenie?')">
                                    <input type="hidden" name="id" value="<?= $item->getId() ?>">
                                    <button type="submit" class="link-danger cursor-pointer">Zmazať</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($equipment)): ?>
                <tr><td colspan="6" class="text-center text-muted">Žiadna technika v databáze.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script src="js/equipment.js"></script>