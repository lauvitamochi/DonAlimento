<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_alimento = $conn->real_escape_string($_POST['id_alimento']);
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $descripcion = $conn->real_escape_string($_POST['descripcion']);
    $fecha_caducidad = $conn->real_escape_string($_POST['fecha_caducidad']);

    $sql = "UPDATE alimento SET
            nombre = '$nombre',
            descripcion = '$descripcion',
            fecha_caducidad = '$fecha_caducidad'
            WHERE id_alimento = '$id_alimento'";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php?status=updated");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>