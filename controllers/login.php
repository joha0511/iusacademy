<?php
include '../db/conexion.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario']; 
    $contraseña_usuario = $_POST['contraseña_usuario']; 

    $sql = "SELECT * FROM usuario WHERE usuario = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $usuario_data = $result->fetch_assoc(); 

        if (password_verify($contraseña_usuario, $usuario_data['contraseña_usuario'])) {

            session_start(); 
            $_SESSION['usuario_id'] = $usuario_data['id_usuario']; 
            $_SESSION['usuario'] = $usuario_data['usuario']; 
            echo "Inicio de sesión exitoso. Bienvenido, " . htmlspecialchars($usuario_data['nombre_usuario']) . "!"; 
            header("Location: ../pages/principal.php"); 
            exit();
        } else {
            echo "Contraseña incorrecta.";
        }
    } else {
        echo "Usuario no encontrado.";
    }

    $stmt->close(); 
}
$conn->close(); 
?>
