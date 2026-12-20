<?php
/** @var \Framework\Http\HttpException $exception */
/** @var bool $showDetail */
/** @var \Framework\Support\View $view */

$view->setLayout('auth');

$code = $exception->getCode();
$texts = [
    400 => ['Neplatná požiadavka', null],
    403 => ['Prístup zamietnutý', 'Na túto stránku nemáte oprávnenie.'],
    404 => ['Stránka sa nenašla', 'Požadovaná stránka alebo záznam neexistuje.'],
    405 => ['Akcia nie je povolená', 'Túto akciu nie je možné vykonať takýmto spôsobom.'],
    409 => ['Akciu nie je možné vykonať', null],
    500 => ['Chyba servera', 'Nastala neočakávaná chyba. Skúste to prosím neskôr.'],
];
[$title, $text] = $texts[$code] ?? ['Chyba', null];
$text ??= $exception->getMessage();
?>

<div class="w-full max-w-md text-center">
    <p class="font-display text-7xl font-bold text-accent"><?= (int)$code ?></p>
    <h1 class="mt-2 text-2xl font-bold"><?= htmlspecialchars($title) ?></h1>
    <p class="mt-2 text-muted"><?= htmlspecialchars($text) ?></p>

    <a href="/" class="btn btn-primary mt-6">
        <i class="fa-solid fa-arrow-left"></i> Späť na úvod
    </a>

    <?php if ($showDetail) : ?>
        <details class="mt-8 text-left text-xs text-muted">
            <summary class="cursor-pointer">Podrobnosti (iba vo vývoji)</summary>
            <?php for ($e = $exception; $e !== null; $e = $e->getPrevious()) : ?>
                <p class="mt-3">
                    <strong><?= htmlspecialchars(get_class($e)) ?></strong>: <?= htmlspecialchars($e->getMessage()) ?><br>
                    <?= htmlspecialchars($e->getFile()) ?>:<?= $e->getLine() ?>
                </p>
                <pre class="overflow-x-auto"><?= htmlspecialchars($e->getTraceAsString()) ?></pre>
            <?php endfor; ?>
        </details>
    <?php endif; ?>
</div>