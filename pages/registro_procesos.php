<?php
include '../controllers/procesos_personalizados.php'; // Asegúrate de que este archivo maneje las operaciones CRUD para procesos
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Procesos</title>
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
                <li><a href="../pages/inicio.php">Cerrar Sesión</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h1 class="mt-5 d-flex justify-content-between align-items-center">
            Gestión de Procesos
            <div class="button-container">
                <button class="btn btn-agregar" data-toggle="modal" data-target="#addModal">Agregar Proceso</button>
                <button class="btn pdf">PDF</button>
                <button class="btn excel">Excel</button>
            </div>
        </h1>

        <!-- Modal para agregar proceso -->
        <div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addModalLabel">Agregar Proceso</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="nombre_proceso">Nombre del Proceso</label>
                                <input type="text" id="nombre_proceso" name="nombre_proceso" class="form-control" placeholder="Nombre del Proceso" required>
                            </div>
                            <div class="form-group">
                                <label for="proceso">Proceso</label>
                                <input type="text" id="proceso" name="proceso" class="form-control" placeholder="Descripción del Proceso" required>
                            </div>
                            <div class="form-group">
                                <label for="descripcion">Descripción</label>
                                <textarea id="descripcion" name="descripcion" class="form-control" placeholder="Detalles del Proceso" required></textarea>
                            </div>
                            <div class="form-group">
                                <label for="tipo_proceso">Tipo de Proceso</label>
                                <select id="tipo_proceso" name="tipo_proceso" class="form-control" required>
                                    <option value="">Seleccione el tipo de proceso</option>
                                    <option value="Ordinario">Ordinario</option>
                                    <option value="Extraordinario">Extraordinario</option>
                                    <option value="Ejecutivo">Ejecutivo</option>
                                    <option value="Emplazamiento">Emplazamiento</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="documentos">Documento</label>
                                <input type="file" id="documentos" name="documentos" class="form-control">
                            </div>
                            <button type="submit" name="create" class="btn btn-primary">Agregar Proceso</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de procesos -->
        <table class="table mt-5">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Proceso</th>
                    <th>Descripción</th>
                    <th>Tipo</th>
                    <th>Documento</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id_proceso']; ?></td>
                    <td><?php echo $row['nombre_proceso']; ?></td>
                    <td><?php echo $row['proceso']; ?></td>
                    <td><?php echo $row['descripcion']; ?></td>
                    <td><?php echo $row['tipo_proceso']; ?></td>
                    <td><a href="../uploads/<?php echo $row['documentos']; ?>" target="_blank">Ver Documento</a></td>
                    <td>
                        <!-- Botón editar -->
                        <button class="transparent-btn" data-toggle="modal" data-target="#editModal<?php echo $row['id_proceso']; ?>">
                            <i class="fa-solid fa-pen-to-square" style="color: #ff6600;"></i>
                        </button>
                        <!-- Botón eliminar -->
                        <form method="POST" class="d-inline">
                            <input type="hidden" name="id_proceso" value="<?php echo $row['id_proceso']; ?>">
                            <button class="transparent-btn" type="submit" name="delete">
                                <i class="fa-solid fa-trash" style="color: #ff6600;"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <!-- Modal para editar proceso -->
                <div class="modal fade" id="editModal<?php echo $row['id_proceso']; ?>" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editModalLabel">Editar Proceso</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form method="POST" enctype="multipart/form-data">
                                    <input type="hidden" name="id_proceso" value="<?php echo $row['id_proceso']; ?>">
                                    <div class="form-group">
                                        <label for="nombre_proceso_edit">Nombre del Proceso</label>
                                        <input type="text" id="nombre_proceso_edit" name="nombre_proceso" class="form-control" value="<?php echo $row['nombre_proceso']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="proceso_edit">Proceso</label>
                                        <input type="text" id="proceso_edit" name="proceso" class="form-control" value="<?php echo $row['proceso']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="descripcion_edit">Descripción</label>
                                        <textarea id="descripcion_edit" name="descripcion" class="form-control" required><?php echo $row['descripcion']; ?></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="tipo_proceso_edit">Tipo de Proceso</label>
                                        <select id="tipo_proceso_edit" name="tipo_proceso" class="form-control" required>
                                            <option value="Ordinario" <?php if($row['tipo_proceso'] == 'Ordinario') echo 'selected'; ?>>Ordinario</option>
                                            <option value="Extraordinario" <?php if($row['tipo_proceso'] == 'Extraordinario') echo 'selected'; ?>>Extraordinario</option>
                                            <option value="Ejecutivo" <?php if($row['tipo_proceso'] == 'Ejecutivo') echo 'selected'; ?>>Ejecutivo</option>
                                            <option value="Emplazamiento" <?php if($row['tipo_proceso'] == 'Emplazamiento') echo 'selected'; ?>>Emplazamiento</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="documentos_edit">Documento</label>
                                        <input type="file" id="documentos_edit" name="documentos" class="form-control">
                                    </div>
                                    <button type="submit" name="update" class="btn btn-primary">Actualizar Proceso</button>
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
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.4.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
