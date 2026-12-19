<?php
declare(strict_types=1);
$user = current_user();
$pageTitle = $title ?? SITE_NAME;
?>
<!DOCTYPE html>
<html lang="el">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | <?= e(SITE_NAME) ?></title>
  <link rel="stylesheet" href="css/style.css?v=1">
  <?php if (!empty($loadLeaflet)): ?>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
  <?php endif; ?>
</head>
<body>
<header class="topbar">
  <div class="container topbar-inner">
    <a class="brand" href="index.php"><?= e(SITE_NAME) ?></a>
    <input type="checkbox" id="nav-toggle" class="nav-toggle">
    <label for="nav-toggle" class="nav-button">☰ Μενού</label>
    <nav class="nav" aria-label="Κύρια πλοήγηση">
      <?= nav_link('index.php', 'Αρχική') ?>
      <?php if ($user !== null): ?>
        <?= nav_link('dashboard.php', 'Dashboard') ?>
        <?php if ($user['role_id'] === 1): ?>
          <?= nav_link('member_reservations.php', 'Κρατήσεις μου') ?>
          <?= nav_link('member_loans.php', 'Δανεισμοί μου') ?>
        <?php elseif ($user['role_id'] === 2): ?>
          <?= nav_link('librarian_books.php', 'Διαχείριση Βιβλίων') ?>
          <?= nav_link('librarian_loans.php', 'Δανεισμοί & Κρατήσεις') ?>
        <?php endif; ?>
        <span class="nav-user"><?= e($user['username']) ?></span>
        <form method="post" action="logout.php" class="inline">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-light">Αποσύνδεση</button>
        </form>
      <?php else: ?>
        <?= nav_link('login.php', 'Σύνδεση') ?>
        <?= nav_link('register.php', 'Εγγραφή') ?>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="container">
<?php foreach (flash_pull() as $msg): ?>
  <p class="flash"><?= e($msg) ?></p>
<?php endforeach; ?>
