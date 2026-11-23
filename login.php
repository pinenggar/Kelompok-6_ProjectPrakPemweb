<?php
require_once "components/components.php";
$status = $_GET['status'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <?php head("Login - PartHub"); ?>
</head>

<body>
  <?php navbar(false, false) ?>
  <?php listAlert($status); ?>
  <section class="container" style="max-width: 460px;">
    <div class="login-brand text-center mt-4 mb-3">
      <?php brandLogo(); ?>
    </div>
    <div class="shadow-lg p-4 rounded bg-white">
      <h1 class="text-center h3 mb-4">Login</h1>
      <form action="logic/auth.logic.php" method="post">
        <div class="mb-3">
          <label for="username" class="form-label">Username</label>
          <input type="text" class="form-control" id="username" name="username" required>
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-accent w-100" name="login" value="login">Login</button>
      </form>
      <a href="register.php" class="btn btn-outline-secondary w-100 mt-3">Belum punya akun? Daftar dulu</a>
    </div>
  </section>
  <?php footer() ?>
</body>

</html>
