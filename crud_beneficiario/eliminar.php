<?php
include 'conexion.php';

if (isset($_GET['id_beneficiario'])) {
    $id_beneficiario = $_GET['id_beneficiario'];

    $sql = "DELETE FROM beneficiario WHERE id_beneficiario = $id_beneficiario";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error al eliminar registro: " . $conn->error;
    }
} else {
    echo "ID de beneficiario no especificado.";
}

$conn->close();
?>