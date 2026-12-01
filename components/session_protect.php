<?php
// Halaman yang butuh login: include file ini paling atas
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/remember_me.php';
app_session_start();
require_once __DIR__ . '/../config/koneksi.php';
remember_me_restore_session($koneksi);

if (!isset($_SESSION['login'])) {
  header("location: login.php?status=harus_login");
  exit;
}
