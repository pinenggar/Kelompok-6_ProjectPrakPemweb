<?php
require_once "components/session_protect.php";
require_once "components/components.php";
$status = $_GET['status'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <?php head("Jual Sparepart"); ?>
</head>

<body>
  <?php navbar() ?>
  <?php listAlert($status); ?>

  <main class="container my-5">
    <h2 class="mb-4">Pasang Iklan Sparepart</h2>
    <div class="card p-4 shadow-sm">
      <form action="logic/add.logic.php" method="post" enctype="multipart/form-data">
        <div class="mb-3">
          <label for="nama" class="form-label fw-bold">Nama Sparepart</label>
          <input name="nama_sparepart" type="text" class="form-control" id="nama" placeholder="Contoh: Kampas Rem Depan Vario 125" required>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="kategori" class="form-label fw-bold">Kategori</label>
            <select name="kategori" id="kategori" class="form-select" required>
              <option value="" selected disabled>Pilih kategori</option>
              <option value="Motor">Motor</option>
              <option value="Mobil">Mobil</option>
              <option value="Lainnya">Lainnya</option>
            </select>
          </div>
          <div class="col-md-6 mb-3">
            <label for="kondisi" class="form-label fw-bold">Kondisi</label>
            <select name="kondisi" id="kondisi" class="form-select" required>
              <option value="" selected disabled>Pilih kondisi</option>
              <option value="Baru">Baru</option>
              <option value="Bekas">Bekas</option>
            </select>
          </div>
        </div>
        <div class="mb-3">
          <label for="harga" class="form-label fw-bold">Harga (Rp)</label>
          <input name="harga" type="number" class="form-control" id="harga" placeholder="Contoh: 85000" min="0" required>
        </div>
        <div class="mb-3">
          <label for="deskripsi" class="form-label fw-bold">Deskripsi</label>
          <textarea name="deskripsi" id="deskripsi" rows="4" class="form-control" placeholder="Merk, kompatibilitas (tipe kendaraan/tahun), kondisi, dll"></textarea>
        </div>
        <div class="mb-4">
          <label for="gambar" class="form-label fw-bold">Gambar Sparepart (JPG, PNG, GIF, WebP; maks. 5 MB)</label>
          <input name="gambar" type="file" class="form-control" id="gambar" accept="image/jpeg,image/png,image/gif,image/webp">
          <img id="preview" class="mt-2 rounded d-none" style="max-height:160px" alt="Preview">
        </div>
        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-accent w-75 shadow-sm">Pasang Iklan</button>
          <button type="reset" class="btn btn-outline-secondary w-25">Reset</button>
        </div>
      </form>
    </div>
  </main>

  <?php footer() ?>
  <script>
    // Preview gambar yang dipilih sebelum diunggah.
    const inp = document.getElementById('gambar'), img = document.getElementById('preview');
    inp.addEventListener('change', () => {
      if (inp.files && inp.files[0]) {
        img.src = URL.createObjectURL(inp.files[0]);
        img.classList.remove('d-none');
      } else {
        img.removeAttribute('src');
        img.classList.add('d-none');
      }
    });
  </script>
</body>

</html>
