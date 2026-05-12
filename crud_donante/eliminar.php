<?php
include 'conexion.php';

if (isset($_GET['id_donante'])) {
    $id_donante = $_GET['id_donante'];

    $sql = "DELETE FROM donante WHERE id_donante = $id_donante";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error al eliminar registro: " . $conn->error;
    }
} else {
    echo "ID de donante no especificado.";
}

$conn->close();
?>