<?php
declare(strict_types=1);
require_once __DIR__ . '/inc/auth.php';
$user = require_role_id(1);
$title = 'Δανεισμοί μου (Placeholder)';
require __DIR__ . '/inc/header.php';
?>
<section class="card">
  <h1>Δανεισμοί μου (Placeholder)</h1>
  <p>Η λειτουργικότητα θα υλοποιηθεί στο Β΄ Μέρος της εργασίας.</p>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
