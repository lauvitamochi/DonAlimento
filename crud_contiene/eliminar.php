<?php
include 'conexion.php';

$id_contiene = isset($_GET['id_contiene']) ? $_GET['id_contiene'] : 0;

if ($id_contiene > 0) {
    $sql = "DELETE FROM contiene WHERE id_contiene = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_contiene);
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