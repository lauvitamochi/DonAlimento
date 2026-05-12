<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_distribucion = $conn->real_escape_string($_POST['id_distribucion']);
    $id_alimento = $conn->real_escape_string($_POST['id_alimento']);
    $cantidad = $conn->real_escape_string($_POST['cantidad']);

    $sql = "INSERT INTO registro (id_distribucion, id_alimento, cantidad) VALUES ('$id_distribucion', '$id_alimento', '$cantidad')";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>