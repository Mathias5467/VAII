<?php
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\View $view */

if (!$user->isLoggedIn()) {
    $view->setLayout('auth');
}
?>

<?php if (!$user->isLoggedIn()) : ?>
    <div class="w-full max-w-3xl py-8">
        <div class="mb-8 flex items-center gap-2 font-display text-xl font-bold">
            <span class="grid h-7 w-7 place-items-center rounded bg-accent text-xs text-ink">
                <i class="fa-solid fa-sliders"></i>
            </span>
            SonusBox
        </div>

        <h1 class="font-display text-4xl font-bold sm:text-5xl">Sklad zvukovej techniky</h1>
        <p class="mt-4 text-lg text-ink-soft">
            Evidencia mikrofónov, mixpultov a kabeláže. Kto ju má, v ktorom boxe je a v ktorom vozidle sa vezie na vystúpenie.
        </p>
        <a href="?c=auth&a=login" class="btn btn-accent mt-6">Prihlásiť sa</a>
        <p class="mt-2 text-sm text-muted">Konto vytvára správca skladu.</p>

        <div class="mt-12 grid gap-4 sm:grid-cols-3">
            <div class="card">
                <i class="fa-solid fa-microphone-lines text-accent"></i>
                <h2 class="mt-2 font-bold">Technika</h2>
                <p class="mt-1 text-sm text-muted">Stav každého kusu, fotografie poškodení a vyhľadávanie.</p>
            </div>
            <div class="card">
                <i class="fa-solid fa-truck text-accent"></i>
                <h2 class="mt-2 font-bold">Boxy a vozidlá</h2>
                <p class="mt-1 text-sm text-muted">Čo je v ktorom boxe a ktoré boxy vezie ktoré vozidlo.</p>
            </div>
            <div class="card">
                <i class="fa-solid fa-screwdriver-wrench text-accent"></i>
                <h2 class="mt-2 font-bold">Servis</h2>
                <p class="mt-1 text-sm text-muted">Prebiehajúce opravy a história aj s nákladmi.</p>
            </div>
        </div>

        <div class="card mt-6 overflow-x-auto p-0">
            <table class="data-table">
                <thead>
                    <tr><th>Rola</th><th>Čo môže</th></tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="font-semibold">Technik</td>
                        <td>Prezerá techniku, mení jej stav a nahráva fotografie poškodení.</td>
                    </tr>
                    <tr>
                        <td class="font-semibold">Šofér</td>
                        <td>Vidí vozidlá a ich boxy, mení stav vozidla a eviduje servis.</td>
                    </tr>
                    <tr>
                        <td class="font-semibold">Správca skladu</td>
                        <td>Spravuje všetko vrátane kategórií, vozidiel a používateľských kont.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
<?php else : ?>
    <div class="page-head">
        <h1 class="page-title">Prehľad skladu</h1>
        <span class="text-sm text-muted"><?= date('d. m. Y') ?></span>
    </div>

    <div data-react="Dashboard">
        <noscript>Na zobrazenie prehľadu je potrebný JavaScript.</noscript>
    </div>
<?php endif; ?>