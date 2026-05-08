<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index,follow">
    <meta name="description" content="Software agenda , util y facil de usar">
    <meta name="keywords" content="agenda, gratis, facil, iterantiva">
    <meta name="author" content="JD TECH, agenda ...">
    
    <link rel="stylesheet" href="../assetes/css/style_home.css">
    <link rel="icon" href="../imagenes/agenda.ico">
    <title>Home</title>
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
            </div>
        </section>

        <section class="LineaInferior">
            <div class="LineaInfIzquierda">
                <h1>Bienvenido a tu Agenda Personal</h1>
                <p class="subtitulo">Gestiona citas, clientes y reportes con estilo ✨</p>
            </div>

            <form class="buscar" action="#" method="GET">
                <input type="text" name="q" placeholder="Buscar...">
                <button type="submit">Buscar</button>
            </form>
        </section>
    </header>

    <main class="layout">
        <section class="menu_vertical">
            <div class="menu_titulo">Menú</div>
            <ul>
                <li><a href="#">Inicio</a></li>
                <li><a href="cita.php">Citas</a></li>
                <li><a href="cliente.php">Clientes</a></li>
                <li><a href="reporte_cliente.php">Reportes</a></li>
                <li><a href="logout.php" class="salir">Cerrar Sesión</a></li>
            </ul>
        </section>

        <section class="contenido">
            <div class="caja_contenido">
                <div class="hero">
                    <img src="../imagenes/hombre_agenda.png" alt="Logo Institucional">
                </div>

                <h1>Sistema para Agendar Citas 1.0</h1>
                <p class="lead">Te ayudamos a organizar y gestionar a tus clientes</p>
                <div class="cta">
                    <span class="badge">¡Por que tus reuniones son importantes!</span>
                </div>

                <div class="cards">
                    <article class="card">
                        <h3>Citas</h3>
                        <p>Registra, agenda y consulta eventos.</p>
                    </article>
                    <article class="card">
                        <h3>Clientes</h3>
                        <p>Mantén tu base de contactos ordenada.</p>
                    </article>
                    <article class="card">
                        <h3>Reportes</h3>
                        <p>Visualiza el progreso de tu agenda.</p>
                    </article>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <section class="redes_sociales">
            <div class="redes">
                <a href="#" aria-label="Facebook"><img src="../imagenes/facebook.png" alt="Facebook"></a>
            </div>
            <div class="redes">
                <a href="#" aria-label="Twitter"><img src="../imagenes/twitter.png" alt="Twitter"></a>
            </div>
            <div class="redes">
                <a href="#" aria-label="Instagram"><img src="../imagenes/instragram.png" alt="Instagram"></a>
            </div>
            <div class="redes">
                <a href="#" aria-label="WhatsApp"><img src="../imagenes/whatsapp.png" alt="WhatsApp"></a>
            </div>
            <div class="redes">
                <a href="#" aria-label="TikTok"><img src="../imagenes/TikTok.png" alt="TikTok"></a>
            </div>
        </section>
        <section class="contacto">
            <a href="contacto.php">Contacto</a>
            <a href="quienes.php">Quienes Somos</a>
            <a href="cliente.php">Nuestros Clientes</a>
        </section>
    </footer>
</body>
</html>

