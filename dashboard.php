<?php
declare(strict_types=1);
require_once __DIR__ . '/inc/auth.php';
$user = require_login();
$booksCount = (int) db()->query('SELECT COUNT(*) FROM books')->fetchColumn();
$activeReservations = (int) db()->query("SELECT COUNT(*) FROM reservations WHERE status = 'active'")->fetchColumn();
$activeLoans = (int) db()->query("SELECT COUNT(*) FROM loans WHERE status = 'active'")->fetchColumn();
$title = 'Dashboard';
require __DIR__ . '/inc/header.php';
?>
<section class="card">
  <h1>Dashboard</h1>
  <p>Συνδεδεμένος χρήστης: <strong><?= e($user['username']) ?></strong> (role_id: <?= (int) $user['role_id'] ?>)</p>
  <div class="stats-grid">
    <div class="stat-box"><strong><?= $booksCount ?></strong><span>Αντίτυπα βιβλίων</span></div>
    <div class="stat-box"><strong><?= $activeReservations ?></strong><span>Ενεργές κρατήσεις</span></div>
    <div class="stat-box"><strong><?= $activeLoans ?></strong><span>Ενεργοί δανεισμοί</span></div>
  </div>
  <?php if ($user['role_id'] === 1): ?>
    <h2>Μενού Μέλους</h2>
    <ul>
      <li><a href="member_reservations.php">Κρατήσεις μου (Placeholder)</a></li>
      <li><a href="member_loans.php">Δανεισμοί μου (Placeholder)</a></li>
    </ul>
  <?php elseif ($user['role_id'] === 2): ?>
    <h2>Μενού Βιβλιοθηκονόμου</h2>
    <ul>
      <li><a href="librarian_books.php">Διαχείριση Βιβλίων (Placeholder)</a></li>
      <li><a href="librarian_loans.php">Δανεισμοί & Κρατήσεις (Placeholder)</a></li>
    </ul>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
