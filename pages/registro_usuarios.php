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
    <link href="../Styles/registro_usuarios.css" rel="stylesheet">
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

    <div class="container">
        <h1 class="mt-5 d-flex justify-content-between align-items-center">
            Gestión de Usuarios
            <div class="button-container">
                <button class="btn btn-agregar" data-toggle="modal" data-target="#addModal">Agregar Usuario</button>
                <button class="btn pdf">PDF</button>
                <button class="btn excel">Excel</button>
            </div>
        </h1>

        <!-- Modal para agregar usuario -->
        <div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addModalLabel">Agregar Usuario</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form method="POST">
                            <div class="form-group">
                                <label for="nombre_usuario">Nombre</label>
                                <input type="text" id="nombre_usuario" name="nombre_usuario" class="form-control" placeholder="Nombre" required>
                            </div>
                            <div class="form-group">
                                <label for="apellido_usuario">Apellido</label>
                                <input type="text" id="apellido_usuario" name="apellido_usuario" class="form-control" placeholder="Apellido" required>
                            </div>
                            <div class="form-group">
                                <label for="usuario">Usuario</label>
                                <input type="text" id="usuario" name="usuario" class="form-control" placeholder="Usuario" required>
                            </div>
                            <div class="form-group">
                                <label for="correo_usuario">Correo Electrónico</label>
                                <input type="email" id="correo_usuario" name="correo_usuario" class="form-control" placeholder="Correo Electrónico" required>
                            </div>
                            <div class="form-group">
                                <label for="contraseña_usuario">Contraseña</label>
                                <input type="password" id="contraseña_usuario" name="contraseña_usuario" class="form-control" placeholder="Contraseña" required>
                            </div>
                            <div class="form-group">
                                <label for="tipo_usuario">Tipo de Usuario</label>
                                <select id="tipo_usuario" name="tipo_usuario" class="form-control" required>
                                    <option value="estudiante">Estudiante</option>
                                    <option value="docente">Docente</option>
                                    <option value="administrativo">Administrativo</option>
                                </select>
                            </div>
                            <button type="submit" name="create" class="btn btn-primary">Agregar Usuario</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de usuarios -->
        <table class="table mt-5">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Usuario</th>
                    <th>Correo</th>
                    <th>Tipo</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id_usuario']; ?></td>
                    <td><?php echo $row['nombre_usuario']; ?></td>
                    <td><?php echo $row['apellido_usuario']; ?></td>
                    <td><?php echo $row['usuario']; ?></td>
                    <td><?php echo $row['correo_usuario']; ?></td>
                    <td><?php echo $row['tipo_usuario']; ?></td>
                    <td>
                        <!-- Botón editar -->
                        <button class="transparent-btn" data-toggle="modal" data-target="#editModal<?php echo $row['id_usuario']; ?>">
                            <i class="fa-solid fa-pen-to-square" style="color: #ff6600;"></i>
                        </button>
                        <!-- Botón eliminar -->
                        <form method="POST" class="d-inline">
                            <input type="hidden" name="id_usuario" value="<?php echo $row['id_usuario']; ?>">
                            <button class="transparent-btn" type="submit" name="delete">
                                <i class="fa-solid fa-trash" style="color: #ff6600;"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <!-- Modal para editar usuario -->
                <div class="modal fade" id="editModal<?php echo $row['id_usuario']; ?>" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editModalLabel">Editar Usuario</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form method="POST">
                                    <input type="hidden" name="id_usuario" value="<?php echo $row['id_usuario']; ?>">
                                    <div class="form-group">
                                        <label for="nombre_usuario_edit">Nombre</label>
                                        <input type="text" id="nombre_usuario_edit" name="nombre_usuario" class="form-control" value="<?php echo $row['nombre_usuario']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="apellido_usuario_edit">Apellido</label>
                                        <input type="text" id="apellido_usuario_edit" name="apellido_usuario" class="form-control" value="<?php echo $row['apellido_usuario']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="usuario_edit">Usuario</label>
                                        <input type="text" id="usuario_edit" name="usuario" class="form-control" value="<?php echo $row['usuario']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="correo_usuario_edit">Correo Electrónico</label>
                                        <input type="email" id="correo_usuario_edit" name="correo_usuario" class="form-control" value="<?php echo $row['correo_usuario']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="contraseña_usuario_edit">Contraseña (dejar en blanco para no cambiar)</label>
                                        <input type="password" id="contraseña_usuario_edit" name="contraseña_usuario" class="form-control" placeholder="Contraseña">
                                    </div>
                                    <div class="form-group">
                                        <label for="tipo_usuario_edit">Tipo de Usuario</label>
                                        <select id="tipo_usuario_edit" name="tipo_usuario" class="form-control" required>
                                            <option value="estudiante" <?php echo ($row['tipo_usuario'] === 'estudiante') ? 'selected' : ''; ?>>Estudiante</option>
                                            <option value="docente" <?php echo ($row['tipo_usuario'] === 'docente') ? 'selected' : ''; ?>>Docente</option>
                                            <option value="administrativo" <?php echo ($row['tipo_usuario'] === 'administrativo') ? 'selected' : ''; ?>>Administrativo</option>
                                        </select>
                                    </div>
                                    <button type="submit" name="update" class="btn btn-primary">Actualizar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
