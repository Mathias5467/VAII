<?php
/** @var string $type */
/** @var array $types */
/** @var bool $history */
/** @var array $rows */
/** @var \Framework\Auth\AppUser $user */

$isAdmin = $user->hasRole('admin');
$date = fn (?string $value): string => $value ? date('d. m. Y', strtotime($value)) : '-';
?>

<div class="page-head">
    <h1 class="page-title">Servis</h1>
    <a href="?c=service&a=create&type=<?= $type ?>" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Nový záznam
    </a>
</div>

<div class="mb-4 flex flex-wrap items-center gap-2">
    <?php if (count($types) > 1) : ?>
        <?php foreach ($types as $key => $config) : ?>
            <a href="?c=service&type=<?= $key ?>" class="btn <?= $key === $type ? 'btn-primary' : '' ?>"><?= $config['label'] ?></a>
        <?php endforeach; ?>
        <span class="grow"></span>
    <?php endif; ?>
    <a href="?c=service&type=<?= $type ?>" class="btn <?= $history ? '' : 'btn-primary' ?>">Prebiehajúci</a>
    <a href="?c=service&type=<?= $type ?>&history=1" class="btn <?= $history ? 'btn-primary' : '' ?>">História</a>
</div>

<div class="card overflow-x-auto p-0">
    <table class="data-table">
        <thead>
            <tr>
                <th>Položka</th>
                <th>Popis</th>
                <th>Od</th>
                <th>Do</th>
                <th>Náklady</th>
                <th>Akcie</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $row) : ?>
                <tr>
                    <td data-label="Položka" class="font-semibold"><?= htmlspecialchars($row['target']) ?></td>
                    <td data-label="Popis"><?= htmlspecialchars($row['description']) ?></td>
                    <td data-label="Od"><?= $date($row['date_from']) ?></td>
                    <td data-label="Do"><?= $date($row['date_to']) ?></td>
                    <td data-label="Náklady"><?= $row['cost'] === null ? '-' : number_format((float)$row['cost'], 2, ',', ' ') . ' €' ?></td>
                    <td data-label="Akcie">
                        <div class="flex gap-3">
                            <?php if ($row['date_to'] === null) : ?>
                                <form action="?c=service&a=finish" method="post"
                                      onsubmit="return confirm('Ukončiť tento servis?')">
                                    <input type="hidden" name="type" value="<?= $type ?>">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <button type="submit" class="link-action cursor-pointer">Ukončiť</button>
                                </form>
                            <?php endif; ?>
                            <?php if ($isAdmin) : ?>
                                <form action="?c=service&a=delete" method="post"
                                      onsubmit="return confirm('Naozaj chcete zmazať tento záznam?')">
                                    <input type="hidden" name="type" value="<?= $type ?>">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <button type="submit" class="link-danger cursor-pointer">Zmazať</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($rows)) : ?>
                <tr><td colspan="6" class="text-center text-muted">Žiadne záznamy.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>