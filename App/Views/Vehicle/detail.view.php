<?php

/** @var \App\Models\Vehicle $vehicle */
/** @var array $state */
/** @var \Framework\Auth\AppUser $user */

$config = [
    'canManage' => $user->hasRole('admin'),
    'canChangeStatus' => $user->hasRole('admin') || $user->hasRole('sofer'),
    'statuses' => \App\Models\Vehicle::STATUSES,
    'state' => $state,
];
?>

<div class="page-head">
    <h1 class="page-title"><?= htmlspecialchars($vehicle->getName()) ?></h1>
    <a href="?c=vehicle" class="btn"><i class="fa-solid fa-chevron-left text-xs"></i> Späť na zoznam</a>
</div>

<div data-react="VehicleBoxes" data-config="<?= htmlspecialchars(json_encode($config, JSON_UNESCAPED_UNICODE)) ?>">
    <noscript>Na zobrazenie detailu vozidla je potrebný JavaScript.</noscript>
</div>