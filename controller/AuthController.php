<?php

require_once __DIR__ . '/../model/Usuario.php';

class AuthController{
  
  public function login(string $correo, string $clave): bool
  {
    if (session_status() !== PHP_SESSION_ACTIVE) {
      session_start();
    }

    $usuarioModel = new Usuario();

    $usuario = $usuarioModel->login($correo, $clave);

    if ($usuario) {
      $_SESSION['id_usuario'] = $usuario['id_usuario'] ?? null;
      $_SESSION['usuario'] = $usuario['nombre'] ?? ($usuario['correo'] ?? null);
      $_SESSION['nombre'] = $usuario['nombre'] ?? null;
      return true;
    }

    return false;
  }
}
?>
