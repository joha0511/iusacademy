<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IusAcademy</title>
    <link href="../styles/pag_principal.css" rel="stylesheet">
</head>
<body>
    <header>
        <div class="logo">
            <h1>IusAcademy</h1>
        </div>
        <nav>
            <ul>
                <li><a href="../pages/principal.php">Inicio</a></li>
                <li><a href="../pages/simulador.php">Simulador</a></li>
                <li><a href="../pages/registro_usuarios.php">Registro Usuario</a></li>
                <li><a href="../pages/registro_procesos.php">Registro Proceso</a></li>
                <li><a href="#">Contacto</a></li>
                <li><a href="../pages/inicio.php">Cerrar Sesion</a></li>
            </ul>
        </nav>
    </header>
    <section class="hero">
        <h2>Simulador de Juzgado Virtual</h2>
    </section>
    <div class="carrusel">
        <button class="atras" id="atras">&#10094;</button>
        <div class="imagenes">
            <div id="img">
                <img class="img" src="../img/bienes_muebles.jpg" alt="imagen 1" loading="lazy">
            </div>
            <div id="texto" class="texto">
                <h3>Usucapion</h3>
                <p>La usucapión es el modo de adquirir la propiedad de los bienes por el transcurso del tiempo, mediante la posesión continuada a titulo de dueño; en contraposición a la prescripción liberatoria o extintiva que es un modo de liberarse del cumplimiento de una obligación.</p>
            </div>
        </div>
        <button class="adelante" id="adelante">&#10095;</button>
    </div>
    <div class="puntos" id="puntos"></div>
    <script src="../js/carrusel.js"></script>
</body>
</html>
