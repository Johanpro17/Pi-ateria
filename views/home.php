<?php
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: ../views/login.php');
    exit();
}

$user = $_SESSION['user'];
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Home</title>
</head>
<body>
  <h2>Home</h2>
  <p>Bienvenido/a: <strong><?php echo htmlspecialchars($user['nombre_user'] . ' ' . $user['apellido_user'], ENT_QUOTES, 'UTF-8'); ?></strong></p>
  <p>Email: <?php echo htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8'); ?></p>

  <form method="POST" action="logout.php" style="margin-top:12px;">
    <button type="button" onclick="window.location.href='../views/login.php'">Volver al login</button>
  </form>
</body>
</html>

