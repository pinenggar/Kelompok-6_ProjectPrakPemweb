<?php
require_once "components/components.php";
$status = $_GET['status'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <?php head("Daftar - SparepartKu"); ?>
</head>

<body class="auth-layout">
  <?php navbar() ?>
  <?php listAlert($status); ?>
  <main class="auth-main">
    <section class="container" style="max-width: 460px;">
      <div class="shadow-lg p-4 rounded bg-white">
        <h1 class="text-center h3 mb-4">Daftar Akun</h1>
        <form action="logic/auth.logic.php" method="post">
          <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" id="username" name="username" required>
          </div>
          <div class="mb-3">
            <label for="no_wa" class="form-label">No. WhatsApp (untuk dihubungi pembeli)</label>
            <input type="text" class="form-control" id="no_wa" name="no_wa" placeholder="Contoh: 081234567890" pattern="[0-9+]{8,16}" required>
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
          </div>
          <div class="mb-3">
            <label for="retype_password" class="form-label">Ulangi Password</label>
            <input type="password" class="form-control" id="retype_password" name="retype_password" required>
          </div>
          <button type="submit" class="btn btn-accent w-100" name="register">Daftar</button>
        </form>
        <a href="login.php" class="btn btn-outline-secondary w-100 mt-3">Menuju ke Login</a>
      </div>
    </section>
  </main>
  <?php footer() ?>
</body>

</html>
