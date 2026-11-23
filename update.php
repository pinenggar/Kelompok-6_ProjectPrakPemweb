<?php
require_once "components/session_protect.php";
require_once "components/components.php";
require_once "config/koneksi.php";

$id = (int)($_GET['id'] ?? 0);
$status = $_GET['status'] ?? '';

$stmt = mysqli_prepare($koneksi, "SELECT * FROM sparepart WHERE id_sparepart = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$data) { header("location: index.php"); exit; }
if ($data['id_user'] != $_SESSION['id_user']) { header("location: index.php?status=bukan_pemilik"); exit; }
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <?php head("Edit Iklan Sparepart"); ?>
</head>

<body>
  <?php navbar() ?>
  <?php listAlert($status); ?>

  <main class="container my-5">
    <h2 class="mb-4">Edit Iklan Sparepart</h2>
    <div class="card p-4 shadow-sm">
      <form action="logic/update.logic.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= (int)$data['id_sparepart'] ?>">
        <div class="mb-3">
          <label class="form-label fw-bold">Nama Sparepart</label>
          <input name="nama_sparepart" type="text" class="form-control" value="<?= e($data['nama_sparepart']) ?>" required>
        </div>
        <div class="row">
          <div class="col-md-4 mb-3">
            <label class="form-label fw-bold">Kategori</label>
            <select name="kategori" class="form-select" required>
              <?php foreach (['Motor', 'Mobil', 'Lainnya'] as $k): ?>
                <option value="<?= $k ?>" <?= $data['kategori'] === $k ? 'selected' : '' ?>><?= $k ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-4 mb-3">
            <label class="form-label fw-bold">Kondisi</label>
            <select name="kondisi" class="form-select" required>
              <?php foreach (['Baru', 'Bekas'] as $k): ?>
                <option value="<?= $k ?>" <?= $data['kondisi'] === $k ? 'selected' : '' ?>><?= $k ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-4 mb-3">
            <label class="form-label fw-bold">Status</label>
            <select name="status" class="form-select" required>
              <?php foreach (['Tersedia', 'Terjual'] as $k): ?>
                <option value="<?= $k ?>" <?= $data['status'] === $k ? 'selected' : '' ?>><?= $k ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label fw-bold">Harga (Rp)</label>
          <input name="harga" type="number" class="form-control" min="0" value="<?= (int)$data['harga'] ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-bold">Deskripsi</label>
          <textarea name="deskripsi" rows="4" class="form-control"><?= e($data['deskripsi']) ?></textarea>
        </div>
        <div class="mb-4">
          <label for="gambar" class="form-label fw-bold">Ganti Gambar (JPG, PNG, GIF, WebP; maks. 5 MB)</label>
          <input name="gambar" type="file" class="form-control" id="gambar" accept="image/jpeg,image/png,image/gif,image/webp">
          <img id="preview" src="<?= e(gambar($data['gambar_url'])) ?>" class="mt-2 rounded" style="max-height:160px" alt="Gambar saat ini">
        </div>
        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-accent w-75 shadow-sm">Simpan Perubahan</button>
          <a href="index.php?mine=1" class="btn btn-outline-secondary w-25">Batal</a>
        </div>
      </form>
    </div>
  </main>

  <?php footer() ?>
  <script>
    const inp = document.getElementById('gambar'), img = document.getElementById('preview');
    inp.addEventListener('change', () => {
      if (inp.files && inp.files[0]) img.src = URL.createObjectURL(inp.files[0]);
    });
  </script>
</body>

</html>
