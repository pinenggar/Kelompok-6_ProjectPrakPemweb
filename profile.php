<?php
require_once "components/session_protect.php";
require_once "components/components.php";
require_once "config/koneksi.php";

$status = $_GET['status'] ?? '';
$id_user = (int)$_SESSION['id_user'];
$stmt = mysqli_prepare($koneksi, "SELECT username, no_wa, alamat FROM users WHERE id_user = ?");
mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);
$profile = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);
if (!$profile) {
  http_response_code(404);
  exit("Profil pengguna tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <?php head("Profil - Part Hub"); ?>
</head>
<body>
  <?php navbar(); ?>
  <?php listAlert($status); ?>
  <main class="container py-4" style="max-width: 700px;">
    <div class="profile-heading text-center mb-4">
      <div class="profile-avatar mx-auto mb-3" aria-hidden="true">
        <svg viewBox="0 0 24 24" focusable="false">
          <circle cx="12" cy="8" r="4"></circle>
          <path d="M4 21v-1a8 8 0 0 1 16 0v1z"></path>
        </svg>
      </div>
      <h1 class="h2 mb-0">Profil</h1>
    </div>
    <div class="card p-4 shadow-sm">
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

        <h2 class="h5">Ubah Password <span class="text-muted fw-normal">(opsional)</span></h2>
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
    </div>
  </main>
  <?php footer(); ?>
</body>
</html>
