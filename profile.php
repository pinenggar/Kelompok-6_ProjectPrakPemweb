<?php
require_once "components/session_protect.php";
require_once "components/components.php";
require_once "config/koneksi.php";

$status = $_GET['status'] ?? '';
$isPublic = isset($_GET['id']);
$id_user = $isPublic ? (int)$_GET['id'] : (int)$_SESSION['id_user'];
if ($id_user < 1) {
  http_response_code(404);
  exit("Profil pengguna tidak ditemukan.");
}

$stmt = mysqli_prepare($koneksi, "SELECT id_user, username, no_wa, alamat, foto_profil, foto_sampul FROM users WHERE id_user = ?");
mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);
$profile = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);
if (!$profile) {
  http_response_code(404);
  exit("Profil pengguna tidak ditemukan.");
}

$isOwnProfile = $id_user === (int)$_SESSION['id_user'];
if ($isPublic) {
  $stmt = mysqli_prepare($koneksi, "SELECT s.*, u.username, u.alamat FROM sparepart s JOIN users u ON u.id_user = s.id_user WHERE s.id_user = ? ORDER BY s.id_sparepart DESC");
  mysqli_stmt_bind_param($stmt, "i", $id_user);
  mysqli_stmt_execute($stmt);
  $products = mysqli_stmt_get_result($stmt);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <?php head(($isPublic ? $profile['username'] : 'Profil') . " - Part Hub"); ?>
</head>
<body>
  <?php navbar(); ?>
  <?php if (!$isPublic) listAlert($status); ?>
  <main class="container py-4 profile-page">
    <section class="profile-header" aria-label="Profil <?= e($profile['username']) ?>">
      <div class="profile-cover"<?php if ($profile['foto_sampul'] !== ''): ?> style="background-image: linear-gradient(180deg, rgba(0,0,0,0.02), rgba(0,0,0,0.3)), url('<?= e(gambar($profile['foto_sampul'])) ?>')"<?php endif; ?>>
        <?php if (!$isPublic): ?>
          <form action="logic/profile_image.logic.php" method="post" enctype="multipart/form-data" class="profile-cover-upload">
            <input type="hidden" name="field" value="foto_sampul">
            <label class="profile-upload-control">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h3l1.5-2h7L17 7h3a1 1 0 0 1 1 1v11H3V8a1 1 0 0 1 1-1Zm8 3a4 4 0 1 0 0 8 4 4 0 0 0 0-8Z"></path></svg>
              <span>Edit foto sampul</span>
              <input type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp" required data-crop-type="cover">
            </label>
          </form>
        <?php endif; ?>
      </div>

      <div class="profile-overview">
        <div class="profile-avatar-wrap">
          <div class="profile-avatar-image">
            <?php if ($profile['foto_profil'] !== ''): ?>
              <img src="<?= e(gambar($profile['foto_profil'])) ?>" alt="Foto profil <?= e($profile['username']) ?>">
            <?php else: ?>
              <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                <circle cx="12" cy="8" r="4"></circle>
                <path d="M4 21v-1a8 8 0 0 1 16 0v1z"></path>
              </svg>
            <?php endif; ?>
          </div>
          <?php if (!$isPublic): ?>
            <form action="logic/profile_image.logic.php" method="post" enctype="multipart/form-data" class="profile-avatar-upload">
              <input type="hidden" name="field" value="foto_profil">
              <label class="profile-upload-control profile-upload-icon" aria-label="Ganti foto profil">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h3l1.5-2h7L17 7h3a1 1 0 0 1 1 1v11H3V8a1 1 0 0 1 1-1Zm8 3a4 4 0 1 0 0 8 4 4 0 0 0 0-8Z"></path></svg>
                <input type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp" required data-crop-type="avatar">
              </label>
            </form>
          <?php endif; ?>
        </div>

        <div class="profile-overview-copy">
          <h1><?= e($profile['username']) ?></h1>
          <p>
            <strong>Alamat:</strong>
            <?= e($profile['alamat'] ?: 'Belum diisi') ?>
          </p>
        </div>
        <div class="profile-overview-actions">
          <?php if ($isPublic && $isOwnProfile): ?>
            <a href="profile.php" class="btn btn-outline-secondary">Edit profil</a>
          <?php elseif (!$isPublic): ?>
            <a href="profile.php?id=<?= (int)$profile['id_user'] ?>" class="btn btn-outline-secondary">Lihat profil publik</a>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <?php if ($isPublic): ?>
      <section class="profile-products" aria-labelledby="profile-products-title">
        <div class="profile-products-heading">
          <h2 id="profile-products-title">Produk dari <?= e($profile['username']) ?></h2>
          <span><?= mysqli_num_rows($products) ?> produk</span>
        </div>
        <div class="product-list-grid">
          <?php if (mysqli_num_rows($products) === 0): ?>
            <div class="product-empty-state">
              <strong>Belum ada produk yang dipasang.</strong>
              <span>Produk dari penjual ini akan muncul di sini.</span>
            </div>
          <?php endif; ?>
          <?php while ($product = mysqli_fetch_assoc($products)) cardProductListing($product); ?>
        </div>
      </section>
    <?php else: ?>
      <section class="profile-settings card p-4 shadow-sm" aria-labelledby="profile-settings-title">
        <div class="profile-settings-heading">
          <h2 id="profile-settings-title">Informasi akun</h2>
          <p>Kelola informasi yang tampil pada profil dan produk Anda.</p>
        </div>
        <form action="logic/profile.logic.php" method="post">
          <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" id="username" name="username" maxlength="100" value="<?= e($profile['username']) ?>" required>
          </div>
          <div class="mb-4">
            <label for="no_wa" class="form-label">Nomor WhatsApp</label>
            <input type="text" class="form-control" id="no_wa" name="no_wa" maxlength="20" pattern="[0-9+]{8,20}" value="<?= e($profile['no_wa']) ?>" required>
          </div>
          <div class="mb-4">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea class="form-control" id="alamat" name="alamat" rows="3" maxlength="255" required><?= e($profile['alamat']) ?></textarea>
            <div class="form-text">Alamat ini akan ditampilkan pada kartu dan detail semua produk yang Anda jual.</div>
          </div>

          <h3 class="h5">Ubah Password <span class="text-muted fw-normal">(opsional)</span></h3>
          <div class="mb-3">
            <label for="password_current" class="form-label">Password saat ini</label>
            <input type="password" class="form-control" id="password_current" name="password_current" autocomplete="current-password">
          </div>
          <div class="mb-3">
            <label for="password_new" class="form-label">Password baru</label>
            <input type="password" class="form-control" id="password_new" name="password_new" autocomplete="new-password">
          </div>
          <div class="mb-4">
            <label for="password_confirm" class="form-label">Konfirmasi password baru</label>
            <input type="password" class="form-control" id="password_confirm" name="password_confirm" autocomplete="new-password">
          </div>
          <button type="submit" class="btn btn-accent">Simpan Profil</button>
        </form>
      </section>
    <?php endif; ?>
  </main>
  <?php footer(); ?>
  <dialog class="profile-crop-dialog" id="profileCropDialog" aria-labelledby="profileCropTitle">
    <div class="profile-crop-content">
      <div class="profile-crop-heading">
        <div>
          <h2 id="profileCropTitle">Atur foto</h2>
          <p>Geser foto untuk mengatur posisi, lalu sesuaikan zoom.</p>
        </div>
        <button type="button" class="profile-crop-close" data-crop-cancel aria-label="Tutup">×</button>
      </div>
      <div class="profile-crop-stage" id="profileCropStage">
        <img id="profileCropImage" alt="Pratinjau crop foto">
      </div>
      <p class="profile-crop-error" id="profileCropError" role="alert" hidden></p>
      <label class="profile-crop-zoom" for="profileCropZoom">
        Zoom
        <input type="range" id="profileCropZoom" min="1" max="3" step="0.01" value="1">
      </label>
      <div class="profile-crop-actions">
        <button type="button" class="btn btn-outline-secondary" data-crop-cancel>Batal</button>
        <button type="button" class="btn btn-accent" id="profileCropApply">Terapkan crop</button>
      </div>
    </div>
  </dialog>
  <script>
    (() => {
      const dialog = document.getElementById('profileCropDialog');
      const stage = document.getElementById('profileCropStage');
      const image = document.getElementById('profileCropImage');
      const zoomInput = document.getElementById('profileCropZoom');
      const errorMessage = document.getElementById('profileCropError');
      const applyButton = document.getElementById('profileCropApply');
      let activeInput = null;
      let activeForm = null;
      let imageUrl = null;
      let cropType = 'avatar';
      let scale = 1;
      let baseScale = 1;
      let offsetX = 0;
      let offsetY = 0;
      let stageWidth = 0;
      let stageHeight = 0;
      let dragState = null;

      function clampOffsets() {
        const width = image.naturalWidth * scale;
        const height = image.naturalHeight * scale;
        offsetX = Math.min(0, Math.max(stageWidth - width, offsetX));
        offsetY = Math.min(0, Math.max(stageHeight - height, offsetY));
      }

      function updatePreview() {
        clampOffsets();
        image.style.width = `${image.naturalWidth * scale}px`;
        image.style.height = `${image.naturalHeight * scale}px`;
        image.style.left = `${offsetX}px`;
        image.style.top = `${offsetY}px`;
      }

      function resetCrop(clearSelection) {
        if (clearSelection && activeInput) activeInput.value = '';
        if (imageUrl) URL.revokeObjectURL(imageUrl);
        image.removeAttribute('src');
        image.style.removeProperty('width');
        image.style.removeProperty('height');
        image.style.removeProperty('left');
        image.style.removeProperty('top');
        activeInput = null;
        activeForm = null;
        imageUrl = null;
        dragState = null;
        applyButton.disabled = false;
        errorMessage.hidden = true;
        errorMessage.textContent = '';
      }

      function showCropError(message) {
        errorMessage.textContent = message;
        errorMessage.hidden = false;
        applyButton.disabled = !image.naturalWidth;
        if (!dialog.open) dialog.showModal();
      }

      function initializeCrop() {
        if (!dialog.open) dialog.showModal();
        stageWidth = stage.clientWidth;
        stageHeight = stage.clientHeight;
        if (!stageWidth || !stageHeight || !image.naturalWidth || !image.naturalHeight) {
          showCropError('Pratinjau foto gagal dimuat. Coba pilih file gambar lain.');
          return;
        }

        baseScale = Math.max(stageWidth / image.naturalWidth, stageHeight / image.naturalHeight);
        scale = baseScale * Number(zoomInput.value);
        offsetX = (stageWidth - image.naturalWidth * scale) / 2;
        offsetY = (stageHeight - image.naturalHeight * scale) / 2;
        updatePreview();
      }

      document.querySelectorAll('[data-crop-type]').forEach((input) => {
        input.addEventListener('change', () => {
          const file = input.files && input.files[0];
          if (!file) return;

          activeInput = input;
          activeForm = input.form;
          cropType = input.dataset.cropType;
          if (imageUrl) URL.revokeObjectURL(imageUrl);
          imageUrl = null;
          image.removeAttribute('src');
          stage.classList.toggle('is-cover-crop', cropType === 'cover');
          document.getElementById('profileCropTitle').textContent =
            cropType === 'cover' ? 'Atur foto sampul' : 'Atur foto profil';
          zoomInput.value = '1';
          errorMessage.hidden = true;
          errorMessage.textContent = '';

          if (file.size > 5 * 1024 * 1024) {
            showCropError('Ukuran foto maksimal 5 MB.');
            activeInput.value = '';
            activeInput = null;
            activeForm = null;
            return;
          }

          imageUrl = URL.createObjectURL(file);
          image.onload = initializeCrop;
          image.onerror = () => showCropError('File tidak dapat dibuka sebagai gambar.');
          image.src = imageUrl;
        });
      });

      zoomInput.addEventListener('input', () => {
        if (!image.naturalWidth || !stageWidth) return;
        const oldScale = scale;
        const focusX = (stageWidth / 2 - offsetX) / oldScale;
        const focusY = (stageHeight / 2 - offsetY) / oldScale;
        scale = baseScale * Number(zoomInput.value);
        offsetX = stageWidth / 2 - focusX * scale;
        offsetY = stageHeight / 2 - focusY * scale;
        updatePreview();
      });

      stage.addEventListener('pointerdown', (event) => {
        if (!dialog.open || !image.naturalWidth) return;
        dragState = { pointerX: event.clientX, pointerY: event.clientY, offsetX, offsetY };
        stage.setPointerCapture(event.pointerId);
        stage.classList.add('is-dragging');
      });

      stage.addEventListener('pointermove', (event) => {
        if (!dragState) return;
        offsetX = dragState.offsetX + event.clientX - dragState.pointerX;
        offsetY = dragState.offsetY + event.clientY - dragState.pointerY;
        updatePreview();
      });

      function stopDragging() {
        dragState = null;
        stage.classList.remove('is-dragging');
      }
      stage.addEventListener('pointerup', stopDragging);
      stage.addEventListener('pointercancel', stopDragging);

      document.querySelectorAll('[data-crop-cancel]').forEach((button) => {
        button.addEventListener('click', () => {
          dialog.close();
          resetCrop(true);
        });
      });

      dialog.addEventListener('cancel', () => resetCrop(true));
      dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
          dialog.close();
          resetCrop(true);
        }
      });

      applyButton.addEventListener('click', () => {
        if (!activeInput || !activeForm || !image.naturalWidth) return;
        applyButton.disabled = true;
        const input = activeInput;
        const form = activeForm;

        const outputWidth = cropType === 'cover' ? 1600 : 512;
        const outputHeight = cropType === 'cover' ? 450 : 512;
        const canvas = document.createElement('canvas');
        canvas.width = outputWidth;
        canvas.height = outputHeight;
        const context = canvas.getContext('2d');
        if (!context) {
          showCropError('Browser tidak dapat memproses crop foto ini.');
          return;
        }

        context.drawImage(
          image,
          -offsetX / scale,
          -offsetY / scale,
          stageWidth / scale,
          stageHeight / scale,
          0,
          0,
          outputWidth,
          outputHeight
        );
        canvas.toBlob((blob) => {
          if (!dialog.open) return;
          if (!blob) {
            showCropError('Crop gagal dibuat. Silakan coba lagi.');
            return;
          }

          const transfer = new DataTransfer();
          transfer.items.add(new File([blob], 'profile-crop.jpg', { type: 'image/jpeg' }));
          input.files = transfer.files;
          dialog.close();
          resetCrop(false);
          form.requestSubmit();
        }, 'image/jpeg', 0.92);
      });
    })();
  </script>
</body>
</html>
