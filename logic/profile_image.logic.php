<?php
require_once __DIR__ . "/../components/session.php";
app_session_start();
require_once __DIR__ . "/../config/koneksi.php";
require_once __DIR__ . "/../components/remember_me.php";
remember_me_restore_session($koneksi);
require_once __DIR__ . "/../components/image_upload.php";

if (!isset($_SESSION['login'])) {
  header("location: ../login.php?status=harus_login");
  exit;
}

$field = $_POST['field'] ?? '';
if (!in_array($field, ['foto_profil', 'foto_sampul'], true)) {
  header("location: ../profile.php?status=gambar_format");
  exit;
}

$upload = simpanGambarUnggahan($_FILES['image'] ?? null, 'profile');
if ($upload['error'] !== null || $upload['path'] === null) {
  $status = $upload['error'] ?? 'gambar_format';
  header("location: ../profile.php?status=" . urlencode($status));
  exit;
}

$id_user = (int)$_SESSION['id_user'];
$stmt = mysqli_prepare($koneksi, "SELECT {$field} FROM users WHERE id_user = ?");
mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$user) {
  hapusGambarUnggahan($upload['path']);
  http_response_code(404);
  exit("Akun pengguna tidak ditemukan.");
}

$oldImage = $user[$field];
$stmt = mysqli_prepare($koneksi, "UPDATE users SET {$field} = ? WHERE id_user = ?");
mysqli_stmt_bind_param($stmt, "si", $upload['path'], $id_user);
if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) === 1) {
  mysqli_stmt_close($stmt);
  hapusGambarUnggahan($oldImage);
  mysqli_close($koneksi);
  header("location: ../profile.php?status=profile_image_saved");
  exit;
}

$error = mysqli_stmt_error($stmt);
mysqli_stmt_close($stmt);
hapusGambarUnggahan($upload['path']);
mysqli_close($koneksi);
error_log("Gagal memperbarui foto {$field} pengguna {$id_user}: {$error}");
header("location: ../profile.php?status=profile_error");
exit;
