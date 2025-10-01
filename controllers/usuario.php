<?php
include '../db/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Crear usuario
    if (isset($_POST['create'])) {
        $nombre_usuario = $_POST['nombre_usuario'];
        $apellido_usuario = $_POST['apellido_usuario'];
        $usuario = $_POST['usuario'];
        $correo_usuario = $_POST['correo_usuario'];
        $contraseña_usuario = password_hash($_POST['contraseña_usuario'], PASSWORD_DEFAULT);
        $tipo_usuario = $_POST['tipo_usuario'];
 
        $sql = "INSERT INTO usuario (nombre_usuario, apellido_usuario, usuario, correo_usuario, contraseña_usuario, tipo_usuario)
                VALUES ('$nombre_usuario', '$apellido_usuario', '$usuario', '$correo_usuario', '$contraseña_usuario', '$tipo_usuario')";
        
        if ($conn->query($sql) === TRUE) {
            $mensaje = "Usuario registrado exitosamente.";
        } else {
            $mensaje = "Error: " . $conn->error;
        }
    }
    // Actualizar usuario
    elseif (isset($_POST['update'])) {
        $id_usuario = $_POST['id_usuario'];
        $nombre_usuario = $_POST['nombre_usuario'];
        $apellido_usuario = $_POST['apellido_usuario'];
        $usuario = $_POST['usuario'];
        $correo_usuario = $_POST['correo_usuario'];
        $contraseña_usuario = password_hash($_POST['contraseña_usuario'], PASSWORD_DEFAULT);
        $tipo_usuario = $_POST['tipo_usuario'];

        $sql = "UPDATE usuario SET nombre_usuario='$nombre_usuario', apellido_usuario='$apellido_usuario', usuario='$usuario', correo_usuario='$correo_usuario', contraseña_usuario='$contraseña_usuario', tipo_usuario='$tipo_usuario'
                WHERE id_usuario=$id_usuario";
        
        if ($conn->query($sql) === TRUE) {
            $mensaje = "Usuario actualizado exitosamente.";
        } else {
            $mensaje = "Error: " . $conn->error;
        }
    }
    // Eliminar usuario
    elseif (isset($_POST['delete'])) {
        $id_usuario = $_POST['id_usuario'];
        $sql = "DELETE FROM usuario WHERE id_usuario=$id_usuario";
        
        if ($conn->query($sql) === TRUE) {
            $mensaje = "Usuario eliminado exitosamente.";
        } else {
            $mensaje = "Error: " . $conn->error;
        }
    }
}

// Obtener todos los usuarios
$result = $conn->query("SELECT * FROM usuario");
?>
