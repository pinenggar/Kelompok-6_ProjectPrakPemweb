<?php
require_once "components/session_protect.php";
require_once "components/components.php";
require_once "config/koneksi.php";

$q = trim($_GET['q'] ?? '');
$kategori = $_GET['kategori'] ?? '';
$kategoriValid = in_array($kategori, ['Motor', 'Mobil', 'Lainnya'], true);

$sql = "SELECT s.*, u.username, u.alamat FROM sparepart s JOIN users u ON u.id_user = s.id_user WHERE 1=1";
if ($q !== '') {
  $sql .= " AND s.nama_sparepart LIKE ?";
}
if ($kategoriValid) {
  $sql .= " AND s.kategori = ?";
}
$sql .= " ORDER BY s.id_sparepart DESC";
$stmt = mysqli_prepare($koneksi, $sql);
if ($q !== '' && $kategoriValid) {
  $searchTerm = "%" . $q . "%";
  mysqli_stmt_bind_param($stmt, "ss", $searchTerm, $kategori);
} elseif ($q !== '') {
  $searchTerm = "%" . $q . "%";
  mysqli_stmt_bind_param($stmt, "s", $searchTerm);
} elseif ($kategoriValid) {
  mysqli_stmt_bind_param($stmt, "s", $kategori);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$resultCount = mysqli_num_rows($result);
$featuredProduct = $resultCount > 0 ? mysqli_fetch_assoc($result) : null;
if ($featuredProduct !== null) mysqli_data_seek($result, 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <?php head("Search - Part Hub"); ?>
</head>
<body>
  <?php navbar(); ?>
  <main class="container py-4 search-page">
    <form method="get" class="search-filter-bar mb-3">
      <div class="search-query">
        <label for="q" class="visually-hidden">Nama sparepart</label>
        <input id="q" type="search" name="q" class="form-control" placeholder="Cari berdasarkan nama sparepart" value="<?= e($q) ?>">
      </div>
      <div class="search-category">
        <label for="kategori" class="visually-hidden">Kategori</label>
        <select id="kategori" name="kategori" class="form-select">
          <option value="">Semua Kategori</option>
          <?php foreach (['Motor', 'Mobil', 'Lainnya'] as $k): ?>
            <option value="<?= e($k) ?>" <?= $kategori === $k ? 'selected' : '' ?>><?= e($k) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="search-filter-actions">
        <button class="btn btn-accent" type="submit">Cari</button>
        <a href="search.php" class="btn btn-outline-secondary">Reset</a>
      </div>
    </form>

    <a class="search-new-banner mb-3" href="for-you.php" aria-label="Lihat rekomendasi produk di For You">
      <?php if ($featuredProduct): ?>
        <img class="search-banner-thumbnail" src="<?= e(gambar($featuredProduct['gambar_url'])) ?>" alt="" aria-hidden="true">
      <?php else: ?>
        <div class="search-new-mark" aria-hidden="true">NEW</div>
      <?php endif; ?>
      <div class="search-banner-copy">
        <h1>Baru untuk Anda</h1>
        <p><?= $resultCount ?> produk cocok dengan pilihan Anda.</p>
        <span>Temukan sparepart terbaru dari para penjual.</span>
      </div>
      <span class="search-banner-cta">Jelajahi For You
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h13m-5-5 5 5-5 5"></path></svg>
      </span>
    </a>

    <section aria-labelledby="search-results-title">
      <div class="product-results-heading">
        <h2 id="search-results-title">Pilihan hari ini</h2>
        <span class="product-location-note">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a8 8 0 0 0-8 8c0 5.2 8 12 8 12s8-6.8 8-12a8 8 0 0 0-8-8Zm0 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6Z"></path></svg>
          Lokasi tiap produk
        </span>
      </div>
      <div class="product-list-grid">
      <?php if ($resultCount === 0): ?>
        <div class="product-empty-state">
          <strong>Tidak ada sparepart yang cocok.</strong>
          <span>Coba ubah kata kunci atau pilih kategori lain.</span>
        </div>
      <?php endif; ?>
      <?php while ($data = mysqli_fetch_assoc($result)): ?>
        <?php cardProductListing($data); ?>
      <?php endwhile; ?>
      </div>
    </section>
  </main>
  <?php footer(); ?>
</body>
</html>
