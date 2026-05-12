<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_donacion = $conn->real_escape_string($_POST['id_donacion']);
    $id_donante = $conn->real_escape_string($_POST['id_donante']);
    $fecha = $conn->real_escape_string($_POST['fecha']);
    $alimento = $conn->real_escape_string($_POST['alimento']);
    $cantidad = $conn->real_escape_string($_POST['cantidad']);

    $sql = "UPDATE donacion SET id_donante = '$id_donante', fecha = '$fecha', alimento = '$alimento', cantidad = '$cantidad' WHERE id_donacion = '$id_donacion'";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>