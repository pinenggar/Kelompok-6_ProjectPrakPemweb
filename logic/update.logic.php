<?php
require_once __DIR__ . "/../components/session.php";
app_session_start();
require_once __DIR__ . "/../config/koneksi.php";
require_once __DIR__ . "/../components/remember_me.php";
remember_me_restore_session($koneksi);
require_once __DIR__ . "/../components/image_upload.php";

if (!isset($_SESSION['login'])) { header("location: ../login.php?status=harus_login"); exit; }

$id             = (int)$_POST['id'];
$id_user        = $_SESSION['id_user'];
$nama_sparepart = trim($_POST['nama_sparepart']);
$kategori       = $_POST['kategori'];
$kondisi        = $_POST['kondisi'];
$harga          = (int)$_POST['harga'];
$status         = $_POST['status'];
$deskripsi      = trim($_POST['deskripsi'] ?? '');

$stmt = mysqli_prepare($koneksi, "SELECT gambar_url FROM sparepart WHERE id_sparepart = ? AND id_user = ?");
mysqli_stmt_bind_param($stmt, "ii", $id, $id_user);
mysqli_stmt_execute($stmt);
$current = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);
if (!$current) {
  header("location: ../index.php?status=bukan_pemilik");
  exit;
}

if (!in_array($kategori, ['Motor', 'Mobil', 'Lainnya']) || !in_array($kondisi, ['Baru', 'Bekas'])
    || !in_array($status, ['Tersedia', 'Terjual']) || $harga < 0) {
  header("location: ../update.php?id=$id&status=gagal"); exit;
}

$upload = simpanGambarUnggahan($_FILES['gambar'] ?? null);
if ($upload['error'] !== null) {
  header("location: ../update.php?id=$id&status=" . urlencode($upload['error']));
  exit;
}
$gambar_url = $upload['path'] ?? $current['gambar_url'];

// "AND id_user = ?" memastikan hanya pemilik yang bisa mengubah
$sql = "UPDATE sparepart SET nama_sparepart = ?, kategori = ?, kondisi = ?, harga = ?,
        deskripsi = ?, status = ?, gambar_url = ? WHERE id_sparepart = ? AND id_user = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "sssisssii", $nama_sparepart, $kategori, $kondisi, $harga, $deskripsi, $status, $gambar_url, $id, $id_user);

if (mysqli_stmt_execute($stmt)) {
  if ($upload['path'] !== null && $upload['path'] !== $current['gambar_url']) {
    hapusGambarUnggahan($current['gambar_url']);
  }
  mysqli_stmt_close($stmt);
  mysqli_close($koneksi);
  header("location: ../index.php?mine=1&status=berhasil_update");
  exit;
}
$error = mysqli_stmt_error($stmt);
if ($upload['path'] !== null) hapusGambarUnggahan($upload['path']);
mysqli_stmt_close($stmt);
mysqli_close($koneksi);
die("Gagal memperbarui data : " . $error);
