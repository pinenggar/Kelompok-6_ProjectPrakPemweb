<?php
require_once __DIR__ . '/session.php';

define('REMEMBER_ME_COOKIE', 'part_hub_remember');
define('REMEMBER_ME_TTL', 2592000);

function remember_me_set_cookie($value, $expires)
{
  $set = setcookie(REMEMBER_ME_COOKIE, $value, [
    'expires' => $expires,
    'path' => app_cookie_path(),
    'secure' => app_cookie_is_secure(),
    'httponly' => true,
    'samesite' => 'Lax',
  ]);
  if (!$set) throw new RuntimeException('Cookie "Ingat saya" gagal disimpan.');
}

function remember_me_clear_cookie()
{
  $cleared = setcookie(REMEMBER_ME_COOKIE, '', [
    'expires' => time() - 3600,
    'path' => app_cookie_path(),
    'secure' => app_cookie_is_secure(),
    'httponly' => true,
    'samesite' => 'Lax',
  ]);
  if (!$cleared) throw new RuntimeException('Cookie "Ingat saya" gagal dihapus.');
  unset($_COOKIE[REMEMBER_ME_COOKIE]);
}

function remember_me_delete_selector($koneksi, $selector)
{
  $stmt = mysqli_prepare($koneksi, "DELETE FROM remember_tokens WHERE selector = ?");
  if (!$stmt) throw new RuntimeException('Gagal menyiapkan penghapusan token: ' . mysqli_error($koneksi));

  mysqli_stmt_bind_param($stmt, "s", $selector);
  if (!mysqli_stmt_execute($stmt)) {
    $error = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    throw new RuntimeException('Gagal menghapus token "Ingat saya": ' . $error);
  }
  mysqli_stmt_close($stmt);
}

function remember_me_revoke_current($koneksi)
{
  if (!isset($_COOKIE[REMEMBER_ME_COOKIE])) return;

  $cookie = $_COOKIE[REMEMBER_ME_COOKIE];
  if (is_string($cookie) && preg_match('/\A([a-f0-9]{32}):[a-f0-9]{64}\z/i', $cookie, $matches)) {
    remember_me_delete_selector($koneksi, $matches[1]);
  }
  remember_me_clear_cookie();
}

function remember_me_revoke_user($koneksi, $id_user)
{
  $stmt = mysqli_prepare($koneksi, "DELETE FROM remember_tokens WHERE id_user = ?");
  if (!$stmt) throw new RuntimeException('Gagal menyiapkan pencabutan token pengguna: ' . mysqli_error($koneksi));

  mysqli_stmt_bind_param($stmt, "i", $id_user);
  if (!mysqli_stmt_execute($stmt)) {
    $error = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    throw new RuntimeException('Gagal mencabut token pengguna: ' . $error);
  }
  mysqli_stmt_close($stmt);
}

function remember_me_issue($koneksi, $id_user)
{
  remember_me_revoke_current($koneksi);

  $selector = bin2hex(random_bytes(16));
  $validator = bin2hex(random_bytes(32));
  $validatorHash = hash('sha256', $validator);
  $expires = time() + REMEMBER_ME_TTL;

  $stmt = mysqli_prepare(
    $koneksi,
    "INSERT INTO remember_tokens (selector, id_user, validator_hash, expires_at)
     VALUES (?, ?, ?, DATE_ADD(CURRENT_TIMESTAMP, INTERVAL 30 DAY))"
  );
  if (!$stmt) throw new RuntimeException('Gagal menyiapkan token "Ingat saya": ' . mysqli_error($koneksi));

  mysqli_stmt_bind_param($stmt, "sis", $selector, $id_user, $validatorHash);
  if (!mysqli_stmt_execute($stmt)) {
    $error = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    throw new RuntimeException('Gagal menyimpan token "Ingat saya": ' . $error);
  }
  mysqli_stmt_close($stmt);

  try {
    remember_me_set_cookie($selector . ':' . $validator, $expires);
  } catch (RuntimeException $error) {
    remember_me_delete_selector($koneksi, $selector);
    throw $error;
  }
}

function remember_me_restore_session($koneksi)
{
  app_session_start();
  if (isset($_SESSION['login']) || !isset($_COOKIE[REMEMBER_ME_COOKIE])) return;

  $cookie = $_COOKIE[REMEMBER_ME_COOKIE];
  if (!is_string($cookie) || !preg_match('/\A([a-f0-9]{32}):([a-f0-9]{64})\z/i', $cookie, $matches)) {
    remember_me_clear_cookie();
    return;
  }

  $selector = $matches[1];
  $validator = $matches[2];
  $stmt = mysqli_prepare(
    $koneksi,
    "SELECT t.validator_hash, u.id_user, u.username
     FROM remember_tokens t
     JOIN users u ON u.id_user = t.id_user
     WHERE t.selector = ? AND t.expires_at > CURRENT_TIMESTAMP"
  );
  if (!$stmt) throw new RuntimeException('Gagal menyiapkan pemulihan session: ' . mysqli_error($koneksi));

  mysqli_stmt_bind_param($stmt, "s", $selector);
  if (!mysqli_stmt_execute($stmt)) {
    $error = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    throw new RuntimeException('Gagal memeriksa token "Ingat saya": ' . $error);
  }
  $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
  mysqli_stmt_close($stmt);

  if (!$user || !hash_equals($user['validator_hash'], hash('sha256', $validator))) {
    remember_me_delete_selector($koneksi, $selector);
    remember_me_clear_cookie();
    return;
  }

  if (!session_regenerate_id(true)) {
    throw new RuntimeException('ID session gagal diperbarui saat login otomatis.');
  }
  $_SESSION['login'] = true;
  $_SESSION['id_user'] = $user['id_user'];
  $_SESSION['username'] = $user['username'];
}
