<?php
require_once __DIR__ . "/../components/session.php";
app_session_start();
require_once __DIR__ . "/../config/koneksi.php";
require_once __DIR__ . "/../components/remember_me.php";
remember_me_restore_session($koneksi);

if (!isset($_SESSION['login'])) {
  header("location: ../login.php?status=harus_login");
  exit;
}

$id_user = (int)$_SESSION['id_user'];
$username = trim($_POST['username'] ?? '');
$no_wa = trim($_POST['no_wa'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$password_current = $_POST['password_current'] ?? '';
$password_new = $_POST['password_new'] ?? '';
$password_confirm = $_POST['password_confirm'] ?? '';

if ($username === '' || strlen($username) > 100 || !preg_match('/^[0-9+]{8,20}$/', $no_wa) || $alamat === '' || strlen($alamat) > 255) {
  header("location: ../profile.php?status=profile_invalid");
  exit;
}

$stmt = mysqli_prepare($koneksi, "SELECT password FROM users WHERE id_user = ?");
mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);
if (!$user) {
  http_response_code(404);
  exit("Akun pengguna tidak ditemukan.");
}

$stmt = mysqli_prepare($koneksi, "SELECT id_user FROM users WHERE username = ? AND id_user <> ?");
mysqli_stmt_bind_param($stmt, "si", $username, $id_user);
mysqli_stmt_execute($stmt);
$duplicate = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);
if ($duplicate) {
  header("location: ../profile.php?status=profile_duplicate");
  exit;
}

$changePassword = $password_current !== '' || $password_new !== '' || $password_confirm !== '';
if ($changePassword) {
  if (!password_verify($password_current, $user['password'])) {
    header("location: ../profile.php?status=profile_current_password");
    exit;
  }
  if ($password_new === '' || $password_new !== $password_confirm) {
    header("location: ../profile.php?status=profile_password_mismatch");
    exit;
  }

  $password_hash = password_hash($password_new, PASSWORD_DEFAULT);
  $stmt = mysqli_prepare($koneksi, "UPDATE users SET username = ?, no_wa = ?, alamat = ?, password = ? WHERE id_user = ?");
  mysqli_stmt_bind_param($stmt, "ssssi", $username, $no_wa, $alamat, $password_hash, $id_user);
} else {
  $stmt = mysqli_prepare($koneksi, "UPDATE users SET username = ?, no_wa = ?, alamat = ? WHERE id_user = ?");
  mysqli_stmt_bind_param($stmt, "sssi", $username, $no_wa, $alamat, $id_user);
}

if ($changePassword && !mysqli_begin_transaction($koneksi)) {
  mysqli_stmt_close($stmt);
  error_log("Gagal memulai transaksi perubahan password pengguna {$id_user}: " . mysqli_error($koneksi));
  header("location: ../profile.php?status=profile_error");
  exit;
}

if (mysqli_stmt_execute($stmt)) {
  mysqli_stmt_close($stmt);
  if ($changePassword) {
    try {
      remember_me_revoke_user($koneksi, $id_user);
      if (!mysqli_commit($koneksi)) {
        throw new RuntimeException('Gagal menyimpan transaksi perubahan password.');
      }
    } catch (RuntimeException $error) {
      mysqli_rollback($koneksi);
      error_log("Gagal mencabut token ingat saya pengguna {$id_user}: " . $error->getMessage());
      header("location: ../profile.php?status=profile_error");
      exit;
    }
    if (isset($_COOKIE[REMEMBER_ME_COOKIE])) remember_me_clear_cookie();
  }
  $_SESSION['username'] = $username;
  mysqli_close($koneksi);
  header("location: ../profile.php?status=profile_saved");
  exit;
}

$error = mysqli_stmt_error($stmt);
$errorCode = mysqli_errno($koneksi);
mysqli_stmt_close($stmt);
if ($changePassword) mysqli_rollback($koneksi);
mysqli_close($koneksi);
if ($errorCode === 1062) {
  header("location: ../profile.php?status=profile_duplicate");
  exit;
}
error_log("Gagal memperbarui profil pengguna {$id_user}: {$error}");
header("location: ../profile.php?status=profile_error");
exit;
