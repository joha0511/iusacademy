<?php
    $servername = "localhost"; 
    $username = "root";         
    $password = "";             
    $database = "iusacademy"; 

    $conn = new mysqli($servername, $username, $password, $database);

    if ($conn->connect_error) {
        die("<div style='color: red;'>Error en la conexión: " . $conn->connect_error . "</div>");
    } else {
        echo "<div style='color: green;'>Conexión exitosa a la base de datos</div>";
    }

    $conn->close();
?>
