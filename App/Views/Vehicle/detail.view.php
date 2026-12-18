<?php
/** @var \App\Models\Vehicle $vehicle */

$boxes = $vehicle->getBoxes();
?>

<div class="page-head">
    <h1 class="page-title"><?= htmlspecialchars($vehicle->getName()) ?></h1>
    <a href="?c=vehicle" class="btn">← Späť na zoznam</a>
</div>

<div class="card mb-6 max-w-2xl">
    <p><strong>Stav:</strong> <?= htmlspecialchars($vehicle->getStatus()) ?></p>
    <p><strong>Kapacita:</strong> <?= count($boxes) ?> / <?= $vehicle->getCapacity() ?> boxov</p>
    <?php if (count($boxes) > $vehicle->getCapacity()): ?>
        <p class="alert mt-3">Vozidlo je preťažené.</p>
    <?php endif; ?>
</div>

<div class="card max-w-2xl">
    <h2 class="mb-3 text-lg font-bold">Naložené boxy</h2>
    <?php if (empty($boxes)): ?>
        <p class="text-muted">Vozidlo nemá priradené žiadne boxy.</p>
    <?php else: ?>
        <ul class="space-y-2">
            <?php foreach ($boxes as $box): ?>
                <li>
                    <span class="font-mono font-semibold"><?= htmlspecialchars($box->getCode()) ?></span>
                    <span class="text-muted"> - <?= htmlspecialchars($box->getDescription()) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>