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
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <?php head("Search - Part Hub"); ?>
</head>
<body>
  <?php navbar(); ?>
  <main class="container py-4">
    <h1 class="h2 mb-3">Search sparepart</h1>
    <form method="get" class="row g-2 mb-4">
      <div class="col-md-7">
        <label for="q" class="visually-hidden">Nama sparepart</label>
        <input id="q" type="search" name="q" class="form-control" placeholder="Cari berdasarkan nama sparepart" value="<?= e($q) ?>">
      </div>
      <div class="col-md-3">
        <label for="kategori" class="visually-hidden">Kategori</label>
        <select id="kategori" name="kategori" class="form-select">
          <option value="">Semua Kategori</option>
          <?php foreach (['Motor', 'Mobil', 'Lainnya'] as $k): ?>
            <option value="<?= e($k) ?>" <?= $kategori === $k ? 'selected' : '' ?>><?= e($k) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2 d-flex gap-2">
        <button class="btn btn-dark w-100" type="submit">Cari</button>
        <a href="search.php" class="btn btn-outline-secondary">Reset</a>
      </div>
    </form>

    <section class="d-flex flex-wrap gap-4 justify-content-start">
      <?php if (mysqli_num_rows($result) === 0): ?>
        <p class="text-muted">Tidak ada sparepart yang cocok dengan pencarian.</p>
      <?php endif; ?>
      <?php while ($data = mysqli_fetch_assoc($result)) cardSparepart($data); ?>
    </section>
  </main>
  <?php footer(); ?>
</body>
</html>
