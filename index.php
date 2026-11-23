<?php
require_once "components/session_protect.php";
require_once "components/components.php";
require_once "config/koneksi.php";

$status   = $_GET['status'] ?? '';
$mine = isset($_GET['mine']);
$id_user = (int)$_SESSION['id_user'];
$countResult = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM sparepart");
$totalSparepart = (int)mysqli_fetch_assoc($countResult)['total'];

$stmt = mysqli_prepare($koneksi, "SELECT COUNT(*) AS total FROM sparepart WHERE id_user = ?");
mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);
$myCount = (int)mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'];
mysqli_stmt_close($stmt);

$sql = "SELECT s.*, u.username FROM sparepart s JOIN users u ON u.id_user = s.id_user";
if ($mine) $sql .= " WHERE s.id_user = ?";
$sql .= " ORDER BY s.id_sparepart DESC LIMIT 6";
$stmt = mysqli_prepare($koneksi, $sql);
if ($mine) mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <?php head("Dasbor - Part Hub"); ?>
</head>

<body>
  <?php navbar() ?>
  <?php listAlert($status); ?>

  <main class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
      <div>
        <h1 class="h2 mb-1">Dasboard</h1>
        <p class="text-muted mb-0">Selamat datang, <?= e($_SESSION['username']) ?>.</p>
      </div>
      <a href="index.php?mine=1" class="btn btn-outline-secondary">Iklan Saya (<?= $myCount ?>)</a>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-sm-6">
        <div class="card shadow-sm h-100"><div class="card-body">
          <div class="text-muted">Total sparepart di marketplace</div>
          <div class="fs-3 fw-bold"><?= $totalSparepart ?></div>
        </div></div>
      </div>
      <div class="col-sm-6">
        <div class="card shadow-sm h-100"><div class="card-body">
          <div class="text-muted">Iklan yang Anda pasang</div>
          <div class="fs-3 fw-bold"><?= $myCount ?></div>
        </div></div>
      </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="h4 mb-0"><?= $mine ? "Iklan Saya" : "Sparepart Terbaru" ?></h2>
      <a href="search.php" class="text-decoration-none">Cari sparepart</a>
    </div>
    <section class="d-flex flex-wrap gap-4 justify-content-start">
      <?php
      if (mysqli_num_rows($result) === 0) {
        echo '<p class="text-muted">Belum ada iklan sparepart.</p>';
      }
      while ($data = mysqli_fetch_assoc($result)) {
        cardSparepart($data);
      }
      ?>
    </section>
  </main>

  <?php footer() ?>
</body>

</html>
