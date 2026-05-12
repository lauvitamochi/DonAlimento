<?php
include 'conexion.php';

// Verificar si se ha recibido el ID del alimento
if (isset($_GET['id_alimento'])) {
    $id_alimento = $_GET['id_alimento'];

    // Preparar la consulta SQL para eliminar el registro
    $sql = "DELETE FROM alimento WHERE id_alimento = '$id_alimento'";

    if ($conn->query($sql) === TRUE) {
        // Redireccionar al usuario a la página principal después de la eliminación exitosa
        header("Location: index.php");
        exit();
    } else {
        echo "Error al eliminar el registro: " . $conn->error;
    }
} else {
    // Si el ID no se especificó, mostrar un mensaje de error
    echo "ID de alimento no especificado.";
}

$conn->close();
?>