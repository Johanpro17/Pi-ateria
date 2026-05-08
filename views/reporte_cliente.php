<?php
session_start();

require_once __DIR__ . '/../config/ClientesController.php';

if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}

$controller = new ClientesController();
$mensaje = '';

// Acciones de borrado
if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    try {
        $controller->eliminar($id);
        $mensaje = 'Cliente eliminado correctamente.';
    } catch (Throwable $e) {
        $mensaje = 'Error al eliminar: ' . $e->getMessage();
    }
}

$clientes = [];
try {
    $clientes = $controller->listar();
} catch (Throwable $e) {
    $mensaje = 'Error al cargar clientes: ' . $e->getMessage();
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Clientes</title>
    <link rel="stylesheet" href="/AgendaJD/assetes/css/style_home.css">
</head>
<body>
<header>
    <section class="LineaSuperior">
        <div class="LineaSupIzquierda">
            <img src="../imagenes/hombre_agenda.png" alt="Logo Institucional">
            <h1>Agenda Digital JD</h1>
        </div>
        <div class="LineaSupDerecha">
            <a href="quienes.php">Quienes somos</a>
            <a href="contact.php">Contacto</a>
            <a href="logout.php">Salir</a>
        </div>
    </section>
    <section class="LineaInferior">
        <div class="LineaInfIzquierda">
            <h1>Reportes</h1>
            <p class="subtitulo">Lista de clientes registrados</p>
        </div>
    </section>
</header>

<main class="layout" style="max-width:1200px;">
    <section class="menu_vertical">
        <div class="menu_titulo">Menú</div>
        <ul>
            <li><a href="home.php">Inicio</a></li>
            <li><a href="cita.php">Citas</a></li>
            <li><a href="cliente.php">Clientes</a></li>
            <li><a href="reporte_cliente.php">Reportes</a></li>
            <li><a href="logout.php" class="salir">Cerrar Sesión</a></li>
        </ul>
    </section>

    <section class="contenido">
        <div class="caja_contenido">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;">
                <h1 style="margin:0;">Clientes registrados</h1>
                <?php if (!empty($mensaje)) : ?>
                    <p style="margin:0;color:#c0392b;font-weight:800;"><?= htmlspecialchars($mensaje) ?></p>
                <?php endif; ?>
            </div>

            <div style="margin-top:14px;display:flex;justify-content:flex-end;">
                <a href="cliente.php" style="text-decoration:none;padding:12px 16px;border-radius:14px;background:#972afd;color:#fff;font-weight:900;">+ Registrar cliente</a>
            </div>

            <div style="margin-top:14px;overflow:auto;">
                <table style="width:100%;border-collapse:separate;border-spacing:0;min-width:860px;">
                    <thead>
                        <tr>
                            <th style="text-align:left;padding:12px;border-bottom:1px solid rgba(255,255,255,.35);background:rgba(151,42,253,.12);">ID</th>
                            <th style="text-align:left;padding:12px;border-bottom:1px solid rgba(255,255,255,.35);background:rgba(151,42,253,.12);">Nombre</th>
                            <th style="text-align:left;padding:12px;border-bottom:1px solid rgba(255,255,255,.35);background:rgba(151,42,253,.12);">Correo</th>
                            <th style="text-align:left;padding:12px;border-bottom:1px solid rgba(255,255,255,.35);background:rgba(151,42,253,.12);">DNI</th>
                            <th style="text-align:left;padding:12px;border-bottom:1px solid rgba(255,255,255,.35);background:rgba(151,42,253,.12);">Tel</th>
                            <th style="text-align:left;padding:12px;border-bottom:1px solid rgba(255,255,255,.35);background:rgba(151,42,253,.12);">Dirección</th>
                            <th style="text-align:center;padding:12px;border-bottom:1px solid rgba(255,255,255,.35);background:rgba(151,42,253,.12);">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clientes as $c) : ?>
                            <tr>
                                <td style="padding:12px;border-bottom:1px solid rgba(255,255,255,.2);font-weight:900;"><?= (int)$c['id_cliente'] ?></td>
                                <td style="padding:12px;border-bottom:1px solid rgba(255,255,255,.2);">
                                    <?= htmlspecialchars($c['nombre_cliente'] . ' ' . $c['apellido_cliente']) ?>
                                </td>
                                <td style="padding:12px;border-bottom:1px solid rgba(255,255,255,.2);"><?= htmlspecialchars($c['correo']) ?></td>
                                <td style="padding:12px;border-bottom:1px solid rgba(255,255,255,.2);"><?= htmlspecialchars($c['dni']) ?></td>
                                <td style="padding:12px;border-bottom:1px solid rgba(255,255,255,.2);"><?= htmlspecialchars($c['telefono'] ?? '') ?></td>
                                <td style="padding:12px;border-bottom:1px solid rgba(255,255,255,.2);"><?= htmlspecialchars($c['direccion'] ?? '') ?></td>
                                <td style="padding:12px;border-bottom:1px solid rgba(255,255,255,.2);text-align:center;">
                                    <a href="cliente.php?id=<?= (int)$c['id_cliente'] ?>" style="text-decoration:none;padding:8px 12px;border-radius:12px;background:rgba(151,42,253,.16);border:1px solid rgba(151,42,253,.25);color:#4b1f75;font-weight:900;display:inline-block;">
                                        Editar
                                    </a>
                                    <a href="reporte_cliente.php?eliminar=<?= (int)$c['id_cliente'] ?>" onclick="return confirm('¿Eliminar este cliente?');" style="margin-left:8px;text-decoration:none;padding:8px 12px;border-radius:12px;background:rgba(241,94,50,.18);border:1px solid rgba(241,94,50,.35);color:#7a260f;font-weight:900;display:inline-block;">
                                        Eliminar
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (empty($clientes)) : ?>
                            <tr>
                                <td colspan="7" style="padding:16px;text-align:center;color:rgba(75,31,117,.9);font-weight:900;">
                                    No hay clientes registrados.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </section>
</main>
</body>
</html>

