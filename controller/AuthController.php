<?php

require_once '../model/User.php';

session_start();

$controller = new User();

// Procesar login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        header('Location: ../views/login.php?error=' . urlencode('Email y password son requeridos.'));
        exit();
    }

    $user = $controller->login($email, $password);

    if ($user !== false) {
        $_SESSION['user'] = [
            'id_user' => (int)$user['id_user'],
            'nombre_user' => $user['nombre_user'],
            'apellido_user' => $user['apellido_user'],
            'email' => $user['email'],
        ];
        header('Location: ../views/home.php');
        exit();
    }

    header('Location: ../views/login.php?error=' . urlencode('Password incorrecto o credenciales inválidas.'));
    exit();
}

// Si se accede directo por GET
header('Location: ../views/login.php');
exit();

