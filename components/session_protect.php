<?php
// Halaman yang butuh login: include file ini paling atas
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['login'])) {
  header("location: login.php?status=harus_login");
  exit;
}
