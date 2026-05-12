<?php
include 'conexion.php';

// Obtener los datos del formulario
$id_beneficiario = $_POST['id_beneficiario'];
$nombre = $_POST['nombre'];
$direccion = $_POST['direccion'];
$telefono = $_POST['telefono'];

// Validar la longitud del teléfono antes de guardar
if (strlen($telefono) > 14) {
    echo "Error: El número de teléfono no puede tener más de 14 caracteres. Por favor, vuelve atrás y corrígelo.";
    exit();
}

// Preparar la consulta SQL para actualizar el registro
$sql = "UPDATE beneficiario SET nombre='$nombre', direccion='$direccion', telefono='$telefono' WHERE id_beneficiario='$id_beneficiario'";

if ($conn->query($sql) === TRUE) {
    header("Location: index.php");
    exit();
} else {
    echo "Error al actualizar el registro: " . $conn->error;
}

$conn->close();
?>