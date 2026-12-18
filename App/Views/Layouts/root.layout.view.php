<?php
/** @var string $contentHTML */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */

\App\Support\SecurityHeaders::send();

$isLogged = $user->isLoggedIn();
$role = $isLogged ? $user->getRole() : null;
$current = strtolower($_GET['c'] ?? 'home');

$initials = '';
if ($isLogged) {
    foreach (explode(' ', $user->getName()) as $part) {
        $initials .= mb_substr($part, 0, 1);
    }
    $initials = mb_strtoupper(mb_substr($initials, 0, 2));
}

$menu = [
    ['c' => 'home', 'label' => 'Dashboard', 'icon' => 'fa-table-cells-large', 'roles' => ['admin', 'technik', 'sofer']],
    ['c' => 'equipment', 'label' => 'Technika', 'icon' => 'fa-microphone-lines', 'roles' => ['admin', 'technik']],
    ['c' => 'box', 'label' => 'Boxy', 'icon' => 'fa-box-archive', 'roles' => ['admin', 'technik', 'sofer']],
    ['c' => 'vehicle', 'label' => 'Vozidlá', 'icon' => 'fa-truck', 'roles' => ['admin', 'technik', 'sofer']],
    ['c' => 'service', 'label' => 'Servis', 'icon' => 'fa-screwdriver-wrench', 'roles' => ['admin', 'technik', 'sofer']],

    ['c' => 'user', 'label' => 'Používatelia', 'icon' => 'fa-users', 'roles' => ['admin']],
    ['c' => 'category', 'label' => 'Kategórie', 'icon' => 'fa-tags', 'roles' => ['admin']],
];
?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SonusBox</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
      integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
      crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="<?= $link->asset('build/app.css') ?>">
    <script type="module" src="<?= $link->asset('build/app.js') ?>"></script>
</head>
<body>
<input type="checkbox" id="menu-toggle" class="menu-check">

<div class="app">
    <aside class="sidebar">
        <div class="brand">
            <span class="brand-mark"><i class="fa-solid fa-sliders"></i></span>
            SonusBox
            <label for="menu-toggle" class="menu-close " aria-label="Zavrieť menu">
                <i class="fa-solid fa-xmark"></i>
            </label>
        </div>

        <?php if ($isLogged): ?>
            <div class="user-card">
                <span class="avatar"><?= htmlspecialchars($initials) ?></span>
                <div>
                    <strong><?= htmlspecialchars($user->getName()) ?></strong>
                    <small><?= htmlspecialchars($user->getRoleLabel()) ?></small>
                </div>
            </div>
        <?php endif; ?>

        <nav class="sidebar-nav">
            <?php foreach ($menu as $item): ?>
                <?php if (in_array($role, $item['roles'], true)): ?>
                    <a href="?c=<?= $item['c'] ?>" class="nav-link <?= $current === $item['c'] ? 'is-active' : '' ?>">
                        <i class="fa-solid <?= $item['icon'] ?>"></i> <?= $item['label'] ?>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>

        <div class="sidebar-footer">
            <?php if ($isLogged): ?>
                <a href="?c=auth&a=logout" class="nav-link">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i> Odhlásiť sa
                </a>
            <?php else: ?>
                <a href="?c=auth&a=login" class="nav-link">
                    <i class="fa-solid fa-arrow-right-to-bracket"></i> Prihlásiť sa
                </a>
            <?php endif; ?>
        </div>
    </aside>

    <div>
        <header class="topbar">
            <label for="menu-toggle" aria-label="Menu"><i class="fa-solid fa-bars"></i></label>
            SonusBox
        </header>
        <main class="main">
            <?= $contentHTML ?>
        </main>
    </div>
</div>
</body>
</html>