<?php
include 'conexion.php';

$id_distribucion = isset($_GET['id_distribucion']) ? $_GET['id_distribucion'] : 0;

if ($id_distribucion > 0) {
    $sql = "DELETE FROM distribucion WHERE id_distribucion = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_distribucion);
    if ($stmt->execute()) {
        header("Location: index.php?eliminado=true");
        exit();
    } else {
        echo "Error al eliminar el registro: " . $stmt->error;
    }
    $stmt->close();
} else {
    echo "ID de registro no especificado.";
}

$conn->close();
?>