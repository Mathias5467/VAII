<?php
/** @var \App\Models\Category[] $categories */
/** @var \App\Models\Box[] $boxes */
/** @var \Framework\Auth\AppUser $user */

$isAdmin = $user->hasRole('admin');
$config = [
    'isAdmin' => $isAdmin,
    'statuses' => \App\Models\Equipment::STATUSES,
    'categories' => array_map(fn ($category) => ['id' => $category->getId(), 'name' => $category->getName()], $categories),
    'boxes' => array_map(fn ($box) => ['id' => $box->getId(), 'code' => $box->getCode()], $boxes),
];
?>

<div class="page-head">
    <h1 class="page-title">Technika</h1>
    <?php if ($isAdmin) : ?>
        <a href="?c=equipment&a=create" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Pridať techniku
        </a>
    <?php endif; ?>
</div>

<div data-react="EquipmentTable" data-config="<?= htmlspecialchars(json_encode($config, JSON_UNESCAPED_UNICODE)) ?>">
    <!-- ak je JS vypnuty -->
    <noscript>Na zobrazenie zoznamu techniky je potrebný JavaScript.</noscript>
</div>