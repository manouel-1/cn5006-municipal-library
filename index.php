<?php
declare(strict_types=1);
require_once __DIR__ . '/inc/auth.php';
$title = 'Αρχική';
$loadLeaflet = true;
require __DIR__ . '/inc/header.php';
?>
<section class="hero card">
  <div>
    <h1>Καλώς ήρθατε στη Δημοτική Βιβλιοθήκη</h1>
    <p>Ανακαλύψτε τον κατάλογο βιβλίων, διαχειριστείτε τις κρατήσεις και τους δανεισμούς σας με ασφάλεια.</p>
    <div class="actions">
      <a class="btn" href="login.php">Σύνδεση</a>
      <a class="btn btn-outline" href="register.php">Εγγραφή</a>
    </div>
  </div>
  <img src="pictures/library-hero.jpg" alt="Αίθουσα Δημοτικής Βιβλιοθήκης" class="hero-img">
</section>
<section class="card">
  <h2>Τοποθεσία Βιβλιοθήκης</h2>
  <p>Ωράριο λειτουργίας: Δευτέρα – Παρασκευή, 08:30 – 20:00.</p>
  <div id="library-map" class="map-box" aria-label="Χάρτης Δημοτικής Βιβλιοθήκης"></div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
