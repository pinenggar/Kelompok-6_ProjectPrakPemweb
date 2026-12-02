<?php
function simpanGambarUnggahan($file, $folder = 'sparepart')
{
  if (!in_array($folder, ['sparepart', 'profile'], true)) {
    throw new InvalidArgumentException('Folder unggahan tidak diizinkan.');
  }

  if ($file === null || !isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
    return ['path' => null, 'error' => null];
  }

  if ($file['error'] !== UPLOAD_ERR_OK) {
    $error = in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)
      ? 'gambar_besar'
      : 'gambar_upload';
    return ['path' => null, 'error' => $error];
  }

  if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
    return ['path' => null, 'error' => 'gambar_format'];
  }

  $size = filesize($file['tmp_name']);
  if ($size === false || $size === 0) {
    return ['path' => null, 'error' => 'gambar_format'];
  }
  if ($size > 5 * 1024 * 1024) {
    return ['path' => null, 'error' => 'gambar_besar'];
  }

  $imageInfo = @getimagesize($file['tmp_name']);
  $extensions = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/gif' => 'gif',
    'image/webp' => 'webp',
  ];
  if ($imageInfo === false || !isset($imageInfo['mime']) || !isset($extensions[$imageInfo['mime']])
      || $imageInfo[0] > 8000 || $imageInfo[1] > 8000
      || $imageInfo[0] * $imageInfo[1] > 40000000) {
    return ['path' => null, 'error' => 'gambar_format'];
  }

  $directory = __DIR__ . '/../uploads/' . $folder;
  if (!is_dir($directory) || !is_writable($directory)) {
    return ['path' => null, 'error' => 'gambar_upload'];
  }

  $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$imageInfo['mime']];
  if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $filename)) {
    return ['path' => null, 'error' => 'gambar_upload'];
  }

  return ['path' => 'uploads/' . $folder . '/' . $filename, 'error' => null];
}

function hapusGambarUnggahan($path)
{
  if (!preg_match('#^uploads/(?:sparepart|profile)/[a-f0-9]{32}\.(?:jpg|png|gif|webp)$#D', (string)$path)) {
    return;
  }

  $filePath = __DIR__ . '/../' . $path;
  if (is_file($filePath) && !unlink($filePath)) {
    error_log("Gagal menghapus gambar unggahan: " . $filePath);
  }
}
