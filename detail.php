<?php
require_once "components/session_protect.php";
require_once "components/components.php";
require_once "config/koneksi.php";

$id = (int)($_GET['id'] ?? 0);

$sql = "SELECT s.*, u.username, u.no_wa, u.alamat, u.foto_profil FROM sparepart s JOIN users u ON u.id_user = s.id_user WHERE s.id_sparepart = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$data) { header("location: index.php"); exit; }

$milikSaya = is_login() && $_SESSION['id_user'] == $data['id_user'];
$tersedia  = $data['status'] === 'Tersedia';

// Link WhatsApp (08xx -> 628xx)
$wa = preg_replace('/\D/', '', $data['no_wa']);
if (strpos($wa, '0') === 0) $wa = '62' . substr($wa, 1);
$pesan = urlencode("Halo, saya tertarik dengan sparepart \"{$data['nama_sparepart']}\" di PartHub. Apakah masih tersedia?");
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <?php head($data['nama_sparepart'] . " - SparepartKu"); ?>
</head>

<body>
  <?php navbar() ?>

  <main class="container my-5">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-accent">Beranda</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= e($data['nama_sparepart']) ?></li>
      </ol>
    </nav>

    <div class="card p-4 shadow-lg">
      <div class="row g-4 align-items-start">
        <div class="col-md-6">
          <img src="<?= e(gambar($data['gambar_url'])) ?>" alt="<?= e($data['nama_sparepart']) ?>"
              class="rounded detail-image w-100"
              onerror="this.onerror=null;this.src='https://placehold.co/600x400?text=Gambar+Error'">
        </div>
        <div class="col-md-6">
          <div class="mb-2">
            <span class="badge text-bg-dark"><?= e($data['kategori']) ?></span>
            <span class="badge <?= $data['kondisi'] === 'Baru' ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= e($data['kondisi']) ?></span>
          </div>
          <h2 class="display-6 mb-2"><?= e($data['nama_sparepart']) ?></h2>
          <p class="fs-3 fw-bold text-accent"><?= rupiah($data['harga']) ?></p>

          <p class="m-0"><span class="fw-bold">Status : </span>
            <span class="fw-bold <?= $tersedia ? 'text-success' : 'text-danger' ?>"><?= e($data['status']) ?></span>
          </p>
          <p class="m-0"><span class="fw-bold">Lokasi : </span><?= nl2br(e($data['alamat'] ?: 'Alamat belum diisi')) ?></p>
          <p class="mb-3"><span class="fw-bold">Dipasang : </span><?= e(date('d M Y', strtotime($data['created_at']))) ?></p>

          <h6 class="fw-bold">Deskripsi</h6>
          <p><?= nl2br(e($data['deskripsi'] ?: '-')) ?></p>

          <section class="detail-seller" aria-labelledby="detailSellerHeading">
            <h3 class="detail-seller-heading" id="detailSellerHeading">Informasi penjual</h3>
            <div class="detail-seller-row">
              <a class="detail-seller-profile" href="profile.php?id=<?= (int)$data['id_user'] ?>">
                <span class="detail-seller-avatar">
                  <?php if ($data['foto_profil'] !== ''): ?>
                    <img src="<?= e(gambar($data['foto_profil'])) ?>" alt="">
                  <?php else: ?>
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                      <circle cx="12" cy="8" r="4"></circle>
                      <path d="M4 21v-1a8 8 0 0 1 16 0v1z"></path>
                    </svg>
                  <?php endif; ?>
                </span>
                <span class="detail-seller-name"><?= e($data['username']) ?></span>
              </a>
              <a class="detail-seller-link" href="profile.php?id=<?= (int)$data['id_user'] ?>">Detail penjual</a>
            </div>
          </section>

          <?php if ($tersedia && !$milikSaya): ?>
            <a href="https://wa.me/<?= e($wa) ?>?text=<?= $pesan ?>" target="_blank" rel="noopener" class="btn btn-success btn-lg shadow mt-3">
              Hubungi Penjual via WhatsApp
            </a>
          <?php endif; ?>

          <?php if ($milikSaya): ?>
            <div class="mt-3 d-flex gap-2 flex-wrap">
              <?php if ($tersedia): ?>
                <form action="logic/status.logic.php" method="post">
                  <input type="hidden" name="id" value="<?= (int)$data['id_sparepart'] ?>">
                  <button type="submit" name="ubah_status" class="btn btn-primary">Tandai Terjual</button>
                </form>
              <?php endif; ?>
              <a href="update.php?id=<?= (int)$data['id_sparepart'] ?>" class="btn btn-warning">Edit</a>
              <form action="logic/delete.logic.php" method="post" onsubmit="return confirm('Yakin hapus iklan ini?')">
                <input type="hidden" name="id" value="<?= (int)$data['id_sparepart'] ?>">
                <button type="submit" class="btn btn-danger">Hapus</button>
              </form>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </main>

  <?php footer() ?>
</body>

</html>
