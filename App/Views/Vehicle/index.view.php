<?php
/** @var \App\Models\Vehicle[] $vehicles */
/** @var \Framework\Auth\AppUser $user */

$isAdmin = $user->hasRole('admin');
$badge = [
    'Dostupné' => 'badge-ok',
    'V servise' => 'badge-warn',
    'Mimo prevádzky' => 'badge-danger',
];
?>

<div class="page-head">
    <h1 class="page-title">Vozidlá</h1>
    <?php if ($isAdmin) : ?>
        <a href="?c=vehicle&a=create" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Nové vozidlo
        </a>
    <?php endif; ?>
</div>

<div class="card overflow-x-auto p-0">
    <table class="data-table">
        <thead>
            <tr>
                <th>Názov</th>
                <th>Naložené boxy</th>
                <th>Stav</th>
                <th>Akcie</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($vehicles as $vehicle) : ?>
                <?php $loaded = count($vehicle->getBoxes()); ?>
                <tr>
                    <td data-label="Názov" class="font-semibold"><?= htmlspecialchars($vehicle->getName()) ?></td>
                    <td data-label="Naložené boxy"><?= $loaded ?> / <?= $vehicle->getCapacity() ?></td>
                    <td data-label="Stav">
                        <span class="badge <?= $badge[$vehicle->getStatus()] ?? 'badge-ok' ?>"><?= htmlspecialchars($vehicle->getStatus()) ?></span>
                    </td>
                    <td data-label="Akcie">
                        <div class="flex gap-3">
                            <a href="?c=vehicle&a=detail&id=<?= $vehicle->getId() ?>" class="link-action">Detail</a>
                            <?php if ($isAdmin) : ?>
                                <a href="?c=vehicle&a=edit&id=<?= $vehicle->getId() ?>" class="link-action">Upraviť</a>
                                <form action="?c=vehicle&a=delete" method="post"
                                      onsubmit="return confirm('Naozaj chcete zmazať toto vozidlo?')">
                                    <input type="hidden" name="id" value="<?= $vehicle->getId() ?>">
                                    <button type="submit" class="link-danger cursor-pointer">Zmazať</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($vehicles)) : ?>
                <tr><td colspan="4" class="text-center text-muted">Zatiaľ žiadne vozidlá.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>