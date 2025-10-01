<?php
require_once __DIR__ . '/../db/conexion.php';

//Función auxiliar para ejecutar SQL

function ejecutar($sql, $conn) {
    if ($conn->query($sql) === TRUE) {
        return true;
    } else {
        echo "Error SQL: " . $conn->error . "\n";
        return false;
    }
}

//PRUEBA 1: Insertar usuario

echo "Prueba 1 (Insertar usuario): ";
$nombre = "Juan";
$apellido = "Pérez";
$user = "juanp";
$correo = "juanp@test.com";
$pass = password_hash("123456", PASSWORD_DEFAULT);
$tipo = "admin";

$sql = "INSERT INTO usuario (nombre_usuario, apellido_usuario, usuario, correo_usuario, contraseña_usuario, tipo_usuario)
        VALUES ('$nombre', '$apellido', '$user', '$correo', '$pass', '$tipo')";

echo ejecutar($sql, $conn) ? "OK\n" : "FAIL\n";

//PRUEBA 2: Actualizar usuario

echo "Prueba 2 (Actualizar usuario): ";
$sql = "UPDATE usuario SET nombre_usuario='Juan Actualizado' WHERE usuario='juanp'";
echo ejecutar($sql, $conn) ? "OK\n" : "FAIL\n";

//PRUEBA 3: Eliminar usuario
echo "Prueba 3 (Eliminar usuario): ";
$sql = "DELETE FROM usuario WHERE usuario='juanp'";
echo ejecutar($sql, $conn) ? "OK\n" : "FAIL\n";

$conn->close();
