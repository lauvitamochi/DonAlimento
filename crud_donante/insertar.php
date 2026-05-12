<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $tipo = $_POST['tipo'];
    $telefono = $_POST['telefono'];
    $dui = $_POST['dui'];
    $alimento = $_POST['alimento'];

    $sql = "INSERT INTO donante (nombre, tipo, telefono, dui, alimento) VALUES ('$nombre', '$tipo', '$telefono', '$dui', '$alimento')";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>