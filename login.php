<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST["usuario"];
    $contrasena = $_POST["contrasena"];

    $servername = "localhost";
    $username = "id21221724_root";
    $password = "@AxelDB1";
    $dbname = "id21221724_axeldb";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("La conexión a la base de datos falló: " . $conn->connect_error);
    }

    $sql = "SELECT contrasena FROM usuarios WHERE usuario='$usuario'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $contrasena_almacenada = $row["contrasena"];

        if (password_verify($contrasena, $contrasena_almacenada)) {
            echo "Inicio de sesión exitoso. ¡Bienvenido, $usuario!";
        } else {
            echo "Inicio de sesión fallido. Verifica tus credenciales.";
        }
    } else {
        echo "Usuario no encontrado. Verifica tus credenciales.";
    }
    
    $conn->close();
}
?>
