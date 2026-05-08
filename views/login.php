<?php
session_start();
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login</title>
  <link rel="stylesheet" href="../assetes/css/style.css">
</head>
<body>

  <div class="container">

    <div class="greeting">
      <h1>Hello!<br>Good Morning</h1>
    </div>

    <div class="login-title">
      Login your account
    </div>

    <?php if (!empty($error)): ?>
      <div style="background:#ffe6e6; color:#b00020; padding:10px 12px; border-radius:8px; margin-bottom:18px; font-weight:600;">
        <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="../controller/AuthController.php">
      <div class="input-group">
        <label>Email</label>
        <input type="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8') : ''; ?>" />
      </div>

      <div class="input-group">
        <label>Password</label>
        <input type="password" name="password" required />
      </div>

      <div class="forgot">
        <a href="#">forget password</a>
      </div>

      <button class="btn-login" type="submit">Login</button>

      <div class="create-account">
        <a href="../views/login.php">Create Account</a>
      </div>
    </form>

  </div>

</body>
</html>

