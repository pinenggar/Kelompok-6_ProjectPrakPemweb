<?php
require_once __DIR__ . '/session.php';
app_session_start();

// ---------- HELPER ----------
function e($str) { return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8'); }
function is_login() { return isset($_SESSION['login']); }
function rupiah($n) { return "Rp " . number_format((int)$n, 0, ',', '.'); }

// Gambar URL lama dan file lokal unggahan; selain itu pakai placeholder.
function gambar($url) {
  $url = trim((string)$url);
  if ($url !== '' && preg_match('#^https?://#i', $url) && filter_var($url, FILTER_VALIDATE_URL)) {
    return $url;
  }
  if (preg_match('#^uploads/(?:sparepart|profile)/[a-f0-9]{32}\.(?:jpg|png|gif|webp)$#D', $url)) {
    return $url;
  }
  return "https://placehold.co/600x400?text=Tanpa+Gambar";
}

function head($title)
{
  $styleVersion = filemtime(__DIR__ . '/../css/style.css');
?>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title) ?></title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
    crossorigin="anonymous">
  <link rel="stylesheet" href="css/style.css?v=<?= e($styleVersion) ?>">
<?php
}

function footer()
{ ?>
  <footer class="site-footer">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
      <?php brandLogo(); ?>
      <p class="mb-0">copy right PT. Pelita &amp; sidiq</p>
    </div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<?php }

function alert($type, $pesan)
{ ?>
  <div class="container pt-3">
    <div class="alert alert-<?= $type ?> m-0 shadow-sm" role="alert"><?= e($pesan) ?></div>
  </div>
<?php }

function listAlert($status)
{
  switch ($status) {
    case "berhasil":          alert("success", "Register berhasil! Silakan login"); break;
    case "berhasil_tambah":   alert("success", "Iklan sparepart berhasil dipasang!"); break;
    case "berhasil_update":   alert("success", "Iklan berhasil diperbarui!"); break;
    case "berhasil_hapus":    alert("success", "Iklan berhasil dihapus!"); break;
    case "berhasil_terjual":  alert("success", "Iklan ditandai Terjual"); break;
    case "gagal_password":    alert("danger", "Error: Konfirmasi password tidak sama"); break;
    case "duplikat":          alert("danger", "Error: Username sudah terdaftar"); break;
    case "gagal_login":       alert("danger", "Error: Username atau password salah"); break;
    case "harus_login":       alert("warning", "Silakan login dulu"); break;
    case "bukan_pemilik":     alert("danger", "Error: Itu bukan iklan milikmu"); break;
    case "url_salah":         alert("danger", "Error: URL gambar harus diawali http:// atau https://"); break;
    case "gagal":             alert("danger", "Error: Terjadi kesalahan"); break;
    case "profile_saved":     alert("success", "Profil berhasil diperbarui."); break;
    case "profile_image_saved": alert("success", "Foto profil atau sampul berhasil diperbarui."); break;
    case "profile_duplicate": alert("danger", "Username sudah digunakan akun lain."); break;
    case "profile_invalid":   alert("danger", "Username, nomor WhatsApp, atau alamat tidak valid."); break;
    case "profile_current_password": alert("danger", "Password saat ini tidak sesuai."); break;
    case "profile_password_mismatch": alert("danger", "Konfirmasi password baru tidak sama."); break;
    case "profile_error":     alert("danger", "Profil gagal diperbarui. Silakan coba lagi."); break;
    case "gambar_format":     alert("danger", "File harus berupa gambar JPG, PNG, GIF, atau WebP yang valid."); break;
    case "gambar_besar":      alert("danger", "Ukuran gambar maksimal 5 MB."); break;
    case "gambar_upload":     alert("danger", "Gambar gagal diunggah. Silakan coba lagi."); break;
  }
}

function brandLogo()
{ ?>
  <a class="navbar-brand brand" href="index.php" aria-label="Part Hub">
    <span class="brand-part">Part</span><span class="brand-hub">Hub</span>
  </a>
<?php }

function cardSparepart($d)
{
  $milikSaya = is_login() && $_SESSION['id_user'] == $d['id_user'];
  $terjual   = $d['status'] === 'Terjual';
?>
  <div class="card card-sparepart h-100 shadow-sm">
    <div class="position-relative">
      <img src="<?= e(gambar($d['gambar_url'])) ?>" class="card-img-top" alt="<?= e($d['nama_sparepart']) ?>" loading="lazy"
          onerror="this.onerror=null;this.src='https://placehold.co/600x400?text=Gambar+Error'">
      <?php if ($terjual): ?><span class="badge text-bg-danger badge-status">Terjual</span><?php endif; ?>
    </div>
    <div class="card-body d-flex flex-column">
      <div class="mb-2">
        <span class="badge text-bg-dark"><?= e($d['kategori']) ?></span>
        <span class="badge <?= $d['kondisi'] === 'Baru' ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= e($d['kondisi']) ?></span>
      </div>
      <h5 class="card-title"><?= e($d['nama_sparepart']) ?></h5>
      <p class="card-text m-0 small text-muted">Penjual: <?= e($d['username']) ?></p>
      <p class="card-text m-0 small text-muted mb-2">Lokasi: <?= e($d['alamat'] ?: 'Alamat belum diisi') ?></p>
      <p class="card-text m-0 mb-3 fs-5 fw-bold text-accent"><?= rupiah($d['harga']) ?></p>

      <div class="mt-auto">
        <?php if ($milikSaya): ?>
          <div class="d-flex gap-2 mb-2">
            <a href="update.php?id=<?= (int)$d['id_sparepart'] ?>" class="btn btn-warning btn-sm w-100">Edit</a>
            <form action="logic/delete.logic.php" method="post" class="w-100" onsubmit="return confirm('Yakin hapus iklan ini?')">
              <input type="hidden" name="id" value="<?= (int)$d['id_sparepart'] ?>">
              <button type="submit" class="btn btn-danger btn-sm w-100">Hapus</button>
            </form>
          </div>
        <?php endif; ?>
        <a href="detail.php?id=<?= (int)$d['id_sparepart'] ?>" class="btn btn-accent w-100">Lihat Detail</a>
      </div>
    </div>
  </div>
<?php
}

function cardProductListing($d)
{
  $milikSaya = is_login() && (int)$_SESSION['id_user'] === (int)$d['id_user'];
?>
  <article class="product-list-card">
    <a class="product-list-image-link" href="detail.php?id=<?= (int)$d['id_sparepart'] ?>" aria-label="Lihat <?= e($d['nama_sparepart']) ?>">
      <img src="<?= e(gambar($d['gambar_url'])) ?>" alt="<?= e($d['nama_sparepart']) ?>" loading="lazy"
          onerror="this.onerror=null;this.src='https://placehold.co/600x400?text=Gambar+Error'">
      <?php if ($d['status'] === 'Terjual'): ?><span class="badge text-bg-danger product-list-status">Terjual</span><?php endif; ?>
    </a>
    <div class="product-list-info">
      <p class="product-list-price"><?= rupiah($d['harga']) ?></p>
      <a class="product-list-title" href="detail.php?id=<?= (int)$d['id_sparepart'] ?>"><?= e($d['nama_sparepart']) ?></a>
      <a class="product-list-seller" href="profile.php?id=<?= (int)$d['id_user'] ?>">Penjual: <?= e($d['username']) ?></a>
      <p class="product-list-location">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a8 8 0 0 0-8 8c0 5.2 8 12 8 12s8-6.8 8-12a8 8 0 0 0-8-8Zm0 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6Z"></path></svg>
        <span><?= e($d['alamat'] ?: 'Alamat belum diisi') ?></span>
      </p>
      <div class="product-list-actions">
        <a href="detail.php?id=<?= (int)$d['id_sparepart'] ?>" class="product-detail-link">Lihat detail</a>
        <?php if ($milikSaya): ?>
          <a href="update.php?id=<?= (int)$d['id_sparepart'] ?>" class="product-owner-link">Edit</a>
          <form action="logic/delete.logic.php" method="post" onsubmit="return confirm('Yakin hapus iklan ini?')">
            <input type="hidden" name="id" value="<?= (int)$d['id_sparepart'] ?>">
            <button type="submit" class="product-owner-link product-delete-link">Hapus</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </article>
<?php
}

function navbar($showBrand = true, $showMainLinks = true)
{
  $currentPage = basename($_SERVER['PHP_SELF'] ?? '');
?>
  <nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
    <div class="container">
      <?php if ($showBrand) brandLogo(); ?>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <?php if (is_login() && $showMainLinks): ?>
            <li class="nav-item"><a class="nav-link<?= $currentPage === 'index.php' ? ' active' : '' ?>" href="index.php" <?= $currentPage === 'index.php' ? 'aria-current="page"' : '' ?>>Dasbor</a></li>
            <li class="nav-item"><a class="nav-link<?= $currentPage === 'search.php' ? ' active' : '' ?>" href="search.php" <?= $currentPage === 'search.php' ? 'aria-current="page"' : '' ?>>Search</a></li>
            <li class="nav-item"><a class="nav-link<?= $currentPage === 'for-you.php' ? ' active' : '' ?>" href="for-you.php" <?= $currentPage === 'for-you.php' ? 'aria-current="page"' : '' ?>>For You</a></li>
            <li class="nav-item"><a class="nav-link<?= $currentPage === 'profile.php' ? ' active' : '' ?>" href="profile.php" <?= $currentPage === 'profile.php' ? 'aria-current="page"' : '' ?>>Profil</a></li>
          <?php endif; ?>
        </ul>
        <?php if (is_login()): ?>
          <div class="d-flex align-items-center gap-2">
            <a href="tambah.php" class="btn btn-accent btn-sm">+ Jual Sparepart</a>
            <form action="logic/auth.logic.php" method="post" class="d-flex align-items-center gap-2" onsubmit="return confirm('Yakin ingin logout?')">
              <span class="small text-muted">Hai, <?= e($_SESSION['username']) ?></span>
              <button class="btn btn-danger btn-sm" type="submit" name="logout">Logout</button>
            </form>
          </div>
        <?php else: ?>
          <div class="d-flex gap-2">
            <a href="login.php" class="btn btn-outline-secondary btn-sm">Login</a>
            <a href="register.php" class="btn btn-accent btn-sm">Daftar</a>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </nav>
<?php
}
