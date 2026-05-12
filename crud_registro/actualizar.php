<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_registro = $conn->real_escape_string($_POST['id_registro']);
    $id_distribucion = $conn->real_escape_string($_POST['id_distribucion']);
    $id_alimento = $conn->real_escape_string($_POST['id_alimento']);
    $cantidad = $conn->real_escape_string($_POST['cantidad']);

    $sql = "UPDATE registro SET id_distribucion = '$id_distribucion', id_alimento = '$id_alimento', cantidad = '$cantidad' WHERE id_registro = '$id_registro'";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>