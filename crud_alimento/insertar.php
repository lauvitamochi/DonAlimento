<?php
// Muestra todos los errores de PHP para facilitar la depuración
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Escapa las variables para prevenir inyección SQL
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $descripcion = $conn->real_escape_string($_POST['descripcion']);
    $fecha_caducidad = $conn->real_escape_string($_POST['fecha_caducidad']);

    // Consulta SQL para insertar datos, usando los nombres de columna correctos
    $sql = "INSERT INTO alimento (nombre, descripcion, fecha_caducidad)
            VALUES ('$nombre', '$descripcion', '$fecha_caducidad')";

    if ($conn->query($sql) === TRUE) {
        // Redirecciona a la página principal con un mensaje de éxito
        header("Location: index.php?status=success");
        exit();
    } else {
        // Muestra un mensaje de error si la consulta falla
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>