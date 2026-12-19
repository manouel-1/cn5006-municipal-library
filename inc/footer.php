<?php
declare(strict_types=1);
?>
</main>
<footer class="footer">
  <div class="container">
    <p><?= e(SITE_NAME) ?> — CN5006 Μέρος Α΄</p>
  </div>
</footer>
<?php if (!empty($loadLeaflet)): ?>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const mapEl = document.getElementById('library-map');
      if (!mapEl || typeof L === 'undefined') return;
      const coords = [37.9542, 23.7024];
      const map = L.map('library-map').setView(coords, 15);
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
      }).addTo(map);
      L.marker(coords).addTo(map).bindPopup('Δημοτική Βιβλιοθήκη').openPopup();
    });
  </script>
<?php endif; ?>
<script src="js/validation.js?v=1"></script>
</body>
</html>
