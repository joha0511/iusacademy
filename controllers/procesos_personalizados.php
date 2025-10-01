<?php
include '../db/conexion.php';

// Crear un proceso
if (isset($_POST['create'])) {
    $nombre_proceso = $_POST['nombre_proceso'];
    $proceso = $_POST['proceso'];
    $descripcion = $_POST['descripcion'];
    $tipo_proceso = $_POST['tipo_proceso'];

    // Manejo de carga de documentos
    $documento_nombre = '';
    if (!empty($_FILES['documentos']['name'])) {
        $documento_nombre = $_FILES['documentos']['name'];
        $documento_tmp = $_FILES['documentos']['tmp_name'];
        $documento_destino = "../uploads/" . basename($documento_nombre);

        // Verificar tipo y tamaño del archivo
        $documento_tipo = mime_content_type($documento_tmp);
        $documento_tamano = $_FILES['documentos']['size'];
        $max_tamano = 5 * 1024 * 1024; // 5MB máximo
        $tipos_permitidos = ['application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/pdf'];

        if (in_array($documento_tipo, $tipos_permitidos) && $documento_tamano <= $max_tamano) {
            if (!move_uploaded_file($documento_tmp, $documento_destino)) {
                echo "<script>alert('Error al mover el archivo al directorio de destino.');</script>";
                exit;
            }
        } else {
            echo "<script>alert('Archivo no permitido o demasiado grande.');</script>";
            exit;
        }
    }

    $sql = "INSERT INTO proceso_personalizado (nombre_proceso, proceso, documentos, descripcion, tipo_proceso) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $nombre_proceso, $proceso, $documento_nombre, $descripcion, $tipo_proceso);

    if ($stmt->execute()) {
        echo "<script>alert('Proceso creado exitosamente.'); window.location.href='registro_procesos.php';</script>";
    } else {
        echo "<script>alert('Error al crear el proceso: " . $stmt->error . "');</script>";
    }
}

// Actualizar un proceso
if (isset($_POST['update'])) {
    $id_proceso = $_POST['id_proceso'];
    $nombre_proceso = $_POST['nombre_proceso'];
    $proceso = $_POST['proceso'];
    $descripcion = $_POST['descripcion'];
    $tipo_proceso = $_POST['tipo_proceso'];

    $documento_nombre = '';
    $update_documento = false;

    if (!empty($_FILES['documentos']['name'])) {
        $documento_nombre = $_FILES['documentos']['name'];
        $documento_tmp = $_FILES['documentos']['tmp_name'];
        $documento_destino = "../uploads/" . basename($documento_nombre);

        // Verificar tipo y tamaño del archivo
        $documento_tipo = mime_content_type($documento_tmp);
        $documento_tamano = $_FILES['documentos']['size'];
        $max_tamano = 5 * 1024 * 1024; // 5MB máximo
        $tipos_permitidos = ['application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/pdf'];

        if (in_array($documento_tipo, $tipos_permitidos) && $documento_tamano <= $max_tamano) {
            if (move_uploaded_file($documento_tmp, $documento_destino)) {
                $update_documento = true;
            } else {
                echo "<script>alert('Error al mover el archivo al directorio de destino.');</script>";
                exit;
            }
        } else {
            echo "<script>alert('Archivo no permitido o demasiado grande.');</script>";
            exit;
        }
    }

    if ($update_documento) {
        $sql = "UPDATE proceso_personalizado SET nombre_proceso = ?, proceso = ?, descripcion = ?, tipo_proceso = ?, documentos = ? WHERE id_proceso = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssi", $nombre_proceso, $proceso, $descripcion, $tipo_proceso, $documento_nombre, $id_proceso);
    } else {
        $sql = "UPDATE procesos SET nombre_proceso = ?, proceso = ?, descripcion = ?, tipo_proceso = ? WHERE id_proceso = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $nombre_proceso, $proceso, $descripcion, $tipo_proceso, $id_proceso);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Proceso actualizado exitosamente.'); window.location.href='registro_procesos.php';</script>";
    } else {
        echo "<script>alert('Error al actualizar el proceso: " . $stmt->error . "');</script>";
    }
}

// Eliminar un proceso
if (isset($_POST['delete'])) {
    $id_proceso = $_POST['id_proceso'];

    $sql = "DELETE FROM proceso_personalizado WHERE id_proceso = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_proceso);

    if ($stmt->execute()) {
        echo "<script>alert('Proceso eliminado exitosamente.'); window.location.href='registro_procesos.php';</script>";
    } else {
        echo "<script>alert('Error al eliminar el proceso: " . $stmt->error . "');</script>";
    }
}

// Consultar procesos
$sql = "SELECT * FROM proceso_personalizado";
$result = $conn->query($sql);
?>
