<?php
include 'conexion.php';

// Habilitar la visualización de errores
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_contiene = $_POST['id_contiene'];
    $id_donacion = $_POST['id_donacion'];
    $id_alimento = $_POST['id_alimento'];
    $cantidad = $_POST['cantidad'];

    // Sentencia preparada para mayor seguridad
    $sql = "UPDATE contiene SET id_donacion = ?, id_alimento = ?, cantidad = ? WHERE id_contiene = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iisi", $id_donacion, $id_alimento, $cantidad, $id_contiene);

    if ($stmt->execute()) {
        header("Location: index.php?id_donacion=" . $id_donacion);
        exit();
    } else {
        echo "Error al actualizar: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Método de solicitud no válido.";
}

$conn->close();
?>