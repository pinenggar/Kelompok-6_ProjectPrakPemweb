<?php
function app_cookie_path()
{
  $scriptName = isset($_SERVER['SCRIPT_NAME']) ? str_replace('\\', '/', $_SERVER['SCRIPT_NAME']) : '';
  $directory = dirname($scriptName);
  if (basename($directory) === 'logic') $directory = dirname($directory);

  $path = '/' . trim($directory, '/');
  return $path === '/' ? '/' : $path . '/';
}

function app_cookie_is_secure()
{
  return isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== '' && strtolower($_SERVER['HTTPS']) !== 'off';
}

function app_session_start()
{
  if (session_status() === PHP_SESSION_ACTIVE) return;
  if (session_status() === PHP_SESSION_DISABLED) {
    throw new RuntimeException('Session PHP sedang dinonaktifkan.');
  }

  ini_set('session.use_strict_mode', '1');
  ini_set('session.use_only_cookies', '1');
  session_set_cookie_params([
    'lifetime' => 0,
    'path' => app_cookie_path(),
    'secure' => app_cookie_is_secure(),
    'httponly' => true,
    'samesite' => 'Lax',
  ]);

  if (!session_start()) {
    throw new RuntimeException('Session gagal dimulai.');
  }
}

function app_clear_session_cookie()
{
  $params = session_get_cookie_params();
  $options = [
    'expires' => time() - 3600,
    'path' => $params['path'],
    'secure' => $params['secure'],
    'httponly' => $params['httponly'],
    'samesite' => isset($params['samesite']) ? $params['samesite'] : 'Lax',
  ];
  if ($params['domain'] !== '') $options['domain'] = $params['domain'];

  if (!setcookie(session_name(), '', $options)) {
    throw new RuntimeException('Cookie session gagal dihapus.');
  }
}
