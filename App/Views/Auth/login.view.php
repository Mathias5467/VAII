<?php

/** @var string|null $message */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Support\View $view */

$view->setLayout('login');
?>

<div class="w-full max-w-sm">
    <div class="mb-6 flex items-center justify-center gap-2 font-display text-xl font-bold">
        <span class="grid h-7 w-7 place-items-center rounded bg-accent text-xs text-ink">
            <i class="fa-solid fa-sliders"></i>
        </span>
        SonusBox
    </div>

    <div data-react="LoginForm">
        <div class="rounded-xl border border-line bg-surface p-6 shadow-sm">
            <h1 class="mb-4 text-2xl font-bold">Prihlásenie</h1>

            <?php if (!empty($message)): ?>
                <div class="mb-4 rounded-md bg-danger/10 px-3 py-2 text-sm text-danger">
                    <i class="fa-solid fa-circle-exclamation mr-1"></i>
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= $link->url('login') ?>" class="space-y-4">
                <div>
                    <label for="username" class="mb-1 block text-sm font-semibold">Prihlasovacie meno</label>
                    <input id="username" name="username" type="text" required autofocus
                        class="w-full rounded-md border border-line-strong bg-surface px-3 py-2 focus:outline-2 focus:outline-accent">
                </div>

                <div>
                    <label for="password" class="mb-1 block text-sm font-semibold">Heslo</label>
                    <input id="password" name="password" type="password" required
                        class="w-full rounded-md border border-line-strong bg-surface px-3 py-2 focus:outline-2 focus:outline-accent">
                </div>

                <button type="submit" name="submit" class="w-full cursor-pointer rounded-md bg-ink px-4 py-2 font-semibold text-surface hover:bg-ink-soft">
                    Prihlásiť sa
                </button>
            </form>
        </div>
    </div>

    <p class="mt-4 text-center text-sm text-muted">Konto ti vytvorí správca skladu.</p>
    <p class="mt-2 text-center text-sm">
        <a href="/" class="font-semibold text-warn"><i class="fa-solid fa-chevron-left text-xs"></i> Späť na úvod</a>
    </p>
</div>