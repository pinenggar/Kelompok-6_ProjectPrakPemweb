<?php
session_start();
require_once __DIR__ . "/../config/koneksi.php";

// REGISTER
if (isset($_POST['register'])) {
  $username        = trim($_POST['username']);
  $no_wa           = trim($_POST['no_wa']);
  $password        = $_POST['password'];
  $retype_password = $_POST['retype_password'];

  if ($password !== $retype_password) {
    header("location: ../register.php?status=gagal_password");
    exit;
  }

  $stmt = mysqli_prepare($koneksi, "SELECT id_user FROM users WHERE username = ?");
  mysqli_stmt_bind_param($stmt, "s", $username);
  mysqli_stmt_execute($stmt);
  if (mysqli_num_rows(mysqli_stmt_get_result($stmt)) > 0) {
    header("location: ../register.php?status=duplikat");
    exit;
  }

  $password_hash = password_hash($password, PASSWORD_DEFAULT);
  $stmt = mysqli_prepare($koneksi, "INSERT INTO users (username, no_wa, password) VALUES (?, ?, ?)");
  mysqli_stmt_bind_param($stmt, "sss", $username, $no_wa, $password_hash);

  if (mysqli_stmt_execute($stmt)) {
    header("location: ../login.php?status=berhasil");
  } else {
    header("location: ../register.php?status=gagal");
  }
  exit;
}

// LOGIN
if (isset($_POST['login'])) {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $stmt = mysqli_prepare($koneksi, "SELECT * FROM users WHERE username = ?");
  mysqli_stmt_bind_param($stmt, "s", $username);
  mysqli_stmt_execute($stmt);
  $data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

  if ($data && password_verify($password, $data['password'])) {
    session_regenerate_id(true);
    $_SESSION['login']    = true;
    $_SESSION['id_user']  = $data['id_user'];
    $_SESSION['username'] = $data['username'];
    header("location: ../index.php");
  } else {
    header("location: ../login.php?status=gagal_login");
  }
  exit;
}

// LOGOUT
if (isset($_POST['logout'])) {
  session_unset();
  session_destroy();
  header("location: ../index.php");
  exit;
}

mysqli_close($koneksi);
