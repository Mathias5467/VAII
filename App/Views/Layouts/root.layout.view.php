<?php
/** @var string $contentHTML */
/** @var \Framework\Auth\AppUser $user */
$isLogged = $user->isLoggedIn();
$isAdmin = $isLogged && $user->hasRole('admin');
$isTechnik = $isLogged && $user->hasRole('technik');
if (!headers_sent()) {
    header('Cache-Control: no-store, no-cache, must-revalidate');
    header('Pragma: no-cache');
}
?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SonusBox</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/styl.css">
</head>
<body>

  <input type="checkbox" id="sidebar-toggle" class="sidebar-toggle-check">
  <label for="sidebar-toggle" class="sidebar-overlay"></label>

  <div class="app-container">

    <header class="app-header">
      <div class="brand-wrapper">
        <label for="sidebar-toggle" class="hamburger-btn" aria-label="Otvoriť menu">
          <i class="fa-solid fa-bars"></i>
        </label>
        <div class="brand">SonusBox</div>
      </div>

      <div class="header-search">
        <input type="text" placeholder="Hľadať...">
      </div>

      <div class="header-user">
        <button class="btn-icon" aria-label="Upozornenia">
          <i class="fa-regular fa-bell"></i>
        </button>
        <?php if ($isLogged): ?>
          <div class="user-badge"><?= htmlspecialchars($user->getName()) ?> (<?= htmlspecialchars($user->getRoleLabel()) ?>)</div>
        <?php else: ?>
          <a href="?c=auth&a=login" class="btn-primary">Prihlásiť sa</a>
        <?php endif; ?>
      </div>
    </header>

    <aside class="app-sidebar">
      <nav class="nav-group">
        <label for="sidebar-toggle" class="sidebar-close-btn" aria-label="Zatvoriť menu">
          <i class="fa-solid fa-xmark"></i>
        </label>

        <a href="?c=home" class="nav-link <?= (!isset($_GET['a']) || $_GET['a'] == 'index') ? 'active' : '' ?>">
            <i class="fa-solid fa-table-cells-large"></i> Dashboard
        </a>
        <?php if ($isAdmin || $isTechnik): ?>
        <a href="?c=equipment" class="nav-link <?= (isset($_GET['c']) && $_GET['c'] == 'equipment') ? 'active' : '' ?>">
            <i class="fa-solid fa-microphone-lines"></i> Technika
        </a>
        <?php endif; ?>
        <?php if ($isLogged): ?>
        <a href="?c=box" class="nav-link <?= (isset($_GET['c']) && $_GET['c'] == 'box') ? 'active' : '' ?>">
            <i class="fa-solid fa-box-archive"></i> Boxy
        </a>
        <a href="#" class="nav-link"><i class="fa-solid fa-truck"></i> Vozidlá</a>
        <a href="#" class="nav-link"><i class="fa-solid fa-screwdriver-wrench"></i> Servis</a>
        <?php endif; ?>
        <?php if ($isAdmin): ?>

        <div class="nav-divider"></div>

        <a href="#" class="nav-link"><i class="fa-solid fa-tags"></i> Kategórie</a>
        <a href="#" class="nav-link"><i class="fa-solid fa-users"></i> Používatelia</a>
        <?php endif; ?>
      </nav>

      <div class="nav-group">
        <?php if ($isLogged): ?>
        <a href="?c=auth&a=logout" class="nav-link"><i class="fa-solid fa-arrow-right-from-bracket"></i> Odhlásiť sa</a>
        <?php else: ?>
        <a href="?c=auth&a=login" class="nav-link"><i class="fa-solid fa-arrow-right-to-bracket"></i> Prihlásiť sa</a>
        <?php endif; ?>
      </div>
    </aside>

    <main class="app-main">
        <?= $contentHTML ?>
    </main>

    <footer class="app-footer">
      &copy; 2025 SonusBox | v1.0.0
    </footer>

  </div>
</body>
</html>