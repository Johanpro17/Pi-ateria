<?php
session_start();

require_once __DIR__ . '/../config/ClientesController.php';

$controller = new ClientesController();
$mensaje = '';

// Si no hay sesión, manda al login
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}

$id_cliente = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$clienteEditar = null;

if ($id_cliente > 0) {
    $clienteEditar = $controller->obtenerPorId($id_cliente);
    if (!$clienteEditar) {
        $mensaje = 'Cliente no encontrado.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? 'guardar';

    $nombre_cliente = trim($_POST['nombre_cliente'] ?? '');
    $apellido_cliente = trim($_POST['apellido_cliente'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $dni = trim($_POST['dni'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');
    $edad = $_POST['edad'] ?? null;
    if ($edad !== null && $edad !== '') {
        $edad = (int)$edad;
    } else {
        $edad = null;
    }

    if ($nombre_cliente === '' || $apellido_cliente === '' || $correo === '' || $dni === '') {
        $mensaje = 'Complete los campos obligatorios (Nombre, Apellido, Correo, DNI).';
    } else {
        $data = [
            'nombre_cliente' => $nombre_cliente,
            'apellido_cliente' => $apellido_cliente,
            'telefono' => $telefono !== '' ? $telefono : null,
            'correo' => $correo,
            'dni' => $dni,
            'direccion' => $direccion !== '' ? $direccion : null,
            'edad' => $edad,
            // Si tu tabla `cliente` no tiene `id_usuario`, esto fallará.
            // Como protección simple, lo enviamos solo si existe en la sesión.
            'id_usuario' => $_SESSION['id_usuario'] ?? null,
        ];

        try {
            if ($accion === 'actualizar' && $id_cliente > 0) {
                $controller->actualizar($id_cliente, $data);
                $mensaje = 'Cliente actualizado correctamente.';
            } else {
                $controller->registrar($data);
                $mensaje = 'Cliente registrado correctamente.';
                // reset
                $clienteEditar = null;
                $id_cliente = 0;
            }
        } catch (Throwable $e) {
            $mensaje = 'Error: ' . $e->getMessage();
        }
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes</title>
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
            <h1>Clientes</h1>
            <p class="subtitulo">Registra, edita y administra tu base de clientes</p>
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
                <h1 style="margin:0;">{Cliente}</h1>
                <?php if (!empty($mensaje)) : ?>
                    <p style="margin:0;color:#c0392b;font-weight:800;"><?= htmlspecialchars($mensaje) ?></p>
                <?php endif; ?>
            </div>

            <?php if ($id_cliente > 0 && $clienteEditar) : ?>
                <h2 style="margin-top:14px;color:#4b1f75;">Editar cliente #<?= (int)$clienteEditar['id_cliente'] ?></h2>
            <?php else: ?>
                <h2 style="margin-top:14px;color:#4b1f75;">Registrar nuevo cliente</h2>
            <?php endif; ?>

            <form method="POST" style="margin-top:14px;display:grid;grid-template-columns:repeat(2, minmax(0,1fr));gap:12px;">
                <input type="hidden" name="accion" value="<?= $id_cliente > 0 ? 'actualizar' : 'guardar' ?>">
                <div>
                    <label>Nombre *</label>
                    <input type="text" name="nombre_cliente" required value="<?= htmlspecialchars($clienteEditar['nombre_cliente'] ?? '') ?>" style="width:100%;padding:10px 12px;border-radius:12px;border:1px solid rgba(255,255,255,.6);">
                </div>
                <div>
                    <label>Apellido *</label>
                    <input type="text" name="apellido_cliente" required value="<?= htmlspecialchars($clienteEditar['apellido_cliente'] ?? '') ?>" style="width:100%;padding:10px 12px;border-radius:12px;border:1px solid rgba(255,255,255,.6);">
                </div>

                <div>
                    <label>Teléfono</label>
                    <input type="text" name="telefono" value="<?= htmlspecialchars($clienteEditar['telefono'] ?? '') ?>" style="width:100%;padding:10px 12px;border-radius:12px;border:1px solid rgba(255,255,255,.6);">
                </div>
                <div>
                    <label>Correo *</label>
                    <input type="email" name="correo" required value="<?= htmlspecialchars($clienteEditar['correo'] ?? '') ?>" style="width:100%;padding:10px 12px;border-radius:12px;border:1px solid rgba(255,255,255,.6);">
                </div>

                <div>
                    <label>DNI *</label>
                    <input type="text" name="dni" required value="<?= htmlspecialchars($clienteEditar['dni'] ?? '') ?>" style="width:100%;padding:10px 12px;border-radius:12px;border:1px solid rgba(255,255,255,.6);">
                </div>
                <div>
                    <label>Edad</label>
                    <input type="number" name="edad" value="<?= htmlspecialchars($clienteEditar['edad'] ?? '') ?>" style="width:100%;padding:10px 12px;border-radius:12px;border:1px solid rgba(255,255,255,.6);">
                </div>

                <div style="grid-column:1/-1;">
                    <label>Dirección</label>
                    <input type="text" name="direccion" value="<?= htmlspecialchars($clienteEditar['direccion'] ?? '') ?>" style="width:100%;padding:10px 12px;border-radius:12px;border:1px solid rgba(255,255,255,.6);">
                </div>

                <div style="grid-column:1/-1;display:flex;gap:12px;flex-wrap:wrap;align-items:center;">
                    <button type="submit" style="border:none;cursor:pointer;padding:12px 16px;border-radius:14px;background:#972afd;color:#fff;font-weight:900;">
                        <?= $id_cliente > 0 ? 'Actualizar' : 'Guardar' ?>
                    </button>

                    <a href="cliente.php" style="text-decoration:none;padding:12px 16px;border-radius:14px;background:#f15e32;color:#fff;font-weight:900;">
                        Nuevo
                    </a>

                    <?php if ($id_cliente > 0) : ?>
                        <a href="reporte_cliente.php" style="text-decoration:none;padding:12px 16px;border-radius:14px;background:rgba(255,255,255,.6);color:#4b1f75;font-weight:900;border:1px solid rgba(255,255,255,.7);">
                            Volver al reporte
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </section>
</main>
</body>
</html>

