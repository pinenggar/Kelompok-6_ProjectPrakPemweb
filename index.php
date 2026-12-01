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
$sql .= " ORDER BY s.id_sparepart DESC";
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
    <?php if (!$mine): ?>
      <section class="market-hero mb-4">
        <div class="market-hero-content">
          <span class="market-eyebrow">MARKETPLACE SPAREPART</span>
          <h1>Temukan part yang tepat untuk <span>perjalananmu.</span></h1>
          <p>Halo, <?= e($_SESSION['username']) ?>. Cari sparepart dari komunitas otomotif dan temukan pilihan yang cocok.</p>
          <form action="search.php" method="get" class="market-search">
            <label for="market-q" class="visually-hidden">Cari sparepart</label>
            <input id="market-q" type="search" name="q" placeholder="Cari kampas rem, busi, aki...">
            <button type="submit" class="btn btn-accent">Cari</button>
          </form>
          <div class="market-hero-meta">
            <span><strong><?= $totalSparepart ?></strong> produk tersedia</span>
            <span class="hero-meta-divider"></span>
            <span>Motor, mobil &amp; aksesori</span>
          </div>
        </div>
        <div class="market-hero-art" aria-hidden="true">
          <div class="hero-visual-glow"></div>
          <div class="hero-visual-card">
            <div class="hero-visual-top">
              <span class="hero-mini-logo">PH</span>
              <span class="hero-live"><i></i> MARKETPLACE</span>
            </div>
            <div class="hero-part-shape"><span></span><span></span><span></span></div>
            <div class="hero-visual-caption">
              <span>Katalog komunitas</span>
              <strong>Temukan. Cocokkan. Jalan.</strong>
            </div>
          </div>
        </div>
      </section>
      <section class="category-section mb-4" aria-label="Kategori sparepart">
        <div class="section-heading">
          <div>
            <span class="section-kicker">PILIH KATEGORI</span>
            <h2>Mulai dari yang kamu butuhkan</h2>
          </div>
          <a href="search.php" class="section-link">Lihat semua <span aria-hidden="true">→</span></a>
        </div>
        <div class="category-grid">
          <a class="category-card category-motor" href="search.php?kategori=Motor">
            <span class="category-mark">MT</span>
            <span class="category-copy"><strong>Sparepart Motor</strong><small>Komponen &amp; aksesori</small></span>
            <span class="category-arrow" aria-hidden="true">↗</span>
          </a>
          <a class="category-card category-mobil" href="search.php?kategori=Mobil">
            <span class="category-mark">MB</span>
            <span class="category-copy"><strong>Sparepart Mobil</strong><small>Rawat, perbaiki, lanjutkan</small></span>
            <span class="category-arrow" aria-hidden="true">↗</span>
          </a>
          <a class="category-card category-lainnya" href="search.php?kategori=Lainnya">
            <span class="category-mark">+</span>
            <span class="category-copy"><strong>Aksesori &amp; lainnya</strong><small>Temukan perlengkapan favorit</small></span>
            <span class="category-arrow" aria-hidden="true">↗</span>
          </a>
        </div>
      </section>
    <?php endif; ?>

    <section class="catalog-section">
      <div class="market-toolbar mb-3">
        <div>
          <span class="section-kicker"><?= $mine ? "DASHBOARD PENJUAL" : "ETALASE PART HUB" ?></span>
          <h2><?= $mine ? "Iklan Saya" : "Pilihan sparepart untukmu" ?></h2>
          <?php if (!$mine): ?><p>Jelajahi produk terbaru dari para penjual.</p><?php else: ?><p>Kelola iklan sparepart yang Anda pasang.</p><?php endif; ?>
        </div>
        <div class="catalog-actions">
          <span class="catalog-count"><?= $mine ? $myCount : $totalSparepart ?> <span>produk</span></span>
          <?php if (!$mine): ?>
            <a href="index.php?mine=1" class="btn btn-outline-secondary">Iklan Saya <span class="mine-count"><?= $myCount ?></span></a>
          <?php else: ?>
            <a href="index.php" class="btn btn-outline-secondary">Lihat Marketplace</a>
          <?php endif; ?>
          <a href="tambah.php" class="btn btn-accent">+ Jual Sparepart</a>
        </div>
      </div>
      <div class="product-grid" aria-label="Daftar sparepart">
      <?php
      if (mysqli_num_rows($result) === 0) {
        echo '<div class="empty-catalog"><strong>Belum ada iklan sparepart.</strong><span>Jadilah yang pertama memasang iklan!</span></div>';
      }
      while ($data = mysqli_fetch_assoc($result)) {
        cardSparepart($data);
      }
      ?>
      </div>
    </section>
  </main>

  <?php footer() ?>
</body>

</html>
