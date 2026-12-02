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
    <h1 class="h2 mb-1">For You</h1>
    <p class="text-muted mb-4">Rekomendasi sparepart terbaru untuk Anda.</p>
    <section class="d-flex flex-wrap gap-4 justify-content-start">
      <?php if (mysqli_num_rows($result) === 0): ?>
        <p class="text-muted">Belum ada sparepart untuk ditampilkan.</p>
      <?php endif; ?>
      <?php while ($data = mysqli_fetch_assoc($result)) cardSparepart($data); ?>
    </section>
  </main>
  <?php footer(); ?>
</body>
</html>
