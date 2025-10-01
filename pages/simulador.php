<?php
include '../controllers/usuario.php'; // Asegúrate de que este archivo maneje las operaciones CRUD para usuarios
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="../Styles/pag_principal.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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


    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
