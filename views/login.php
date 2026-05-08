<?php

session_start();

require_once __DIR__ . '/../controller/AuthController.php';

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $correo = trim($_POST['txtUser'] ?? '');
  $clave = trim($_POST['txtPass'] ?? '');

  if ($correo === '' || $clave === '') {
    $mensaje = 'Complete todos los campos';
  } else {

    $auth = new AuthController();

    if ($auth->login($correo, $clave)) {
      header('Location: home.php');
      exit;
    }

    $mensaje = 'Correo o clave incorrectos';

  }

}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index,follow">
    <meta name="description" content="Software agenda , util y facil de usar">
    <meta name="keywords" content="agenda, gratis, facil, iterantiva">
    <meta name="author" content="JD TECH, agenda ...">
    
    <link rel="stylesheet" href="../assetes/css/style.css">
    <link rel="icon" href="../imagenes/agenda.ico">

    <title>Login Agenda</title>
</head>
<body>
    <header>
        <main>
            <div class="caja">
                <form action="" method="POST" id="frmLogin">
                    <img src="../imagenes/hombre_agenda.png" alt="Loga Empresarial">
                    <h1>Acceso al Sistema</h1>
                    <p>Credenciales</p>
                    <?php if (!empty($mensaje)) : ?>
                        <p style="color:red; margin-top:8px;"><?= htmlspecialchars($mensaje) ?></p>
                    <?php endif; ?>
                    <input type="text" name="txtUser" placeholder="Aqui Correo" required>
                    <input type="password" name="txtPass" placeholder="Aqui Contraseña" required>
                    <div class="buttons">
                        <button type="submit" id="btnPrimary">Ingresar</button>
                        <button type="reset" id="btnSecundary">Cancelar</button>
                    </div>
                </form>
        </div>
        </main>
    </header>
        
    
</body>
</html>