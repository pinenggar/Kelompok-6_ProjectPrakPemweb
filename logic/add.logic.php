<?php
require_once __DIR__ . "/../components/session.php";
app_session_start();
require_once __DIR__ . "/../config/koneksi.php";
require_once __DIR__ . "/../components/remember_me.php";
remember_me_restore_session($koneksi);
require_once __DIR__ . "/../components/image_upload.php";

if (!isset($_SESSION['login'])) { header("location: ../login.php?status=harus_login"); exit; }

$id_user        = $_SESSION['id_user'];
$nama_sparepart = trim($_POST['nama_sparepart']);
$kategori       = $_POST['kategori'];
$kondisi        = $_POST['kondisi'];
$harga          = (int)$_POST['harga'];
$deskripsi      = trim($_POST['deskripsi'] ?? '');
$status         = "Tersedia";

if (!in_array($kategori, ['Motor', 'Mobil', 'Lainnya']) || !in_array($kondisi, ['Baru', 'Bekas']) || $harga < 0) {
  header("location: ../tambah.php?status=gagal"); exit;
}

$upload = simpanGambarUnggahan($_FILES['gambar'] ?? null);
if ($upload['error'] !== null) {
  header("location: ../tambah.php?status=" . urlencode($upload['error']));
  exit;
}
$gambar_url = $upload['path'] ?? "https://placehold.co/600x400?text=Tanpa+Gambar";

$sql = "INSERT INTO sparepart (id_user, nama_sparepart, kategori, kondisi, harga, deskripsi, status, gambar_url)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "isssisss", $id_user, $nama_sparepart, $kategori, $kondisi, $harga, $deskripsi, $status, $gambar_url);

if (mysqli_stmt_execute($stmt)) {
  mysqli_stmt_close($stmt);
  mysqli_close($koneksi);
  header("location: ../index.php?mine=1&status=berhasil_tambah");
  exit;
}
$error = mysqli_stmt_error($stmt);
if ($upload['path'] !== null) hapusGambarUnggahan($upload['path']);
mysqli_stmt_close($stmt);
mysqli_close($koneksi);
die("Gagal menambahkan data : " . $error);
