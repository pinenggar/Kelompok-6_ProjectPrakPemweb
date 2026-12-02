<?php
require_once "components/session_protect.php";
require_once "components/components.php";
require_once "config/koneksi.php";

$result = mysqli_query(
  $koneksi,
  "SELECT s.*, u.username, u.alamat FROM sparepart s JOIN users u ON u.id_user = s.id_user ORDER BY s.id_sparepart DESC LIMIT 12"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <?php head("For You - Part Hub"); ?>
</head>
<body>
  <?php navbar(); ?>
  <main class="container py-4">
    <section aria-labelledby="for-you-results-title">
      <div class="product-results-heading">
        <h1 id="for-you-results-title">Pilihan hari ini</h1>
        <span class="product-location-note">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a8 8 0 0 0-8 8c0 5.2 8 12 8 12s8-6.8 8-12a8 8 0 0 0-8-8Zm0 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6Z"></path></svg>
          Lokasi tiap produk
        </span>
      </div>
      <div class="product-list-grid">
      <?php if (mysqli_num_rows($result) === 0): ?>
        <div class="product-empty-state">
          <strong>Belum ada sparepart untuk ditampilkan.</strong>
          <span>Produk terbaru akan muncul di sini.</span>
        </div>
      <?php endif; ?>
      <?php while ($data = mysqli_fetch_assoc($result)) cardProductListing($data); ?>
      </div>
    </section>
  </main>
  <?php footer(); ?>
</body>
</html>
