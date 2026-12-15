<?php
// Verifica si se ha enviado el formulario de registro
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recupera las credenciales del formulario
    $nombre = $_POST["nombre_reg"];
    $email = $_POST["email_reg"];
    $usuario = $_POST["usuario_reg"];
    $contrasena = $_POST["contrasena_reg"];

    $contrasena_cifrada = password_hash($contrasena, PASSWORD_DEFAULT);

    $servername = "localhost";
    $username = "id21221724_root";
    $password = "@AxelDB1";
    $dbname = "id21221724_axeldb";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("La conexión a la base de datos falló: " . $conn->connect_error);
    }

    $check_column_query = "SHOW COLUMNS FROM usuarios LIKE 'contrasena'";
    $check_column_result = $conn->query($check_column_query);

    if ($check_column_result->num_rows == 0) {
        $add_column_query = "ALTER TABLE usuarios ADD COLUMN contrasena VARCHAR(255) NOT NULL";
        $conn->query($add_column_query);
    }

    $sql = "INSERT INTO usuarios (nombre, email, usuario, contrasena) VALUES ('$nombre', '$email', '$usuario', '$contrasena_cifrada')";

    if ($conn->query($sql) === TRUE) {
        echo '<script>alert("Usuario registrado correctamente."); window.location.href = "index.html";</script>';
    } else {
        echo '<script>alert("Error al registrar el usuario: ' . $conn->error . '");</script>';
    }

    $conn->close();
}
?>
