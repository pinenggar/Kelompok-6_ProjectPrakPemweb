<?php
require_once __DIR__ . "/../components/session.php";
app_session_start();
require_once __DIR__ . "/../config/koneksi.php";
require_once __DIR__ . "/../components/remember_me.php";
remember_me_restore_session($koneksi);

if (!isset($_SESSION['login'])) { header("location: ../login.php?status=harus_login"); exit; }

$id      = (int)($_POST['id'] ?? 0);
$id_user = $_SESSION['id_user'];

$stmt = mysqli_prepare($koneksi, "UPDATE sparepart SET status = 'Terjual' WHERE id_sparepart = ? AND id_user = ?");
mysqli_stmt_bind_param($stmt, "ii", $id, $id_user);

if (mysqli_stmt_execute($stmt)) {
  mysqli_stmt_close($stmt);
  mysqli_close($koneksi);
  header("location: ../index.php?mine=1&status=berhasil_terjual");
  exit;
}
$error = mysqli_stmt_error($stmt);
mysqli_stmt_close($stmt);
mysqli_close($koneksi);
die("Gagal mengubah status: " . $error);
