<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_distribucion = $_POST['id_distribucion'];
    $fecha = $_POST['fecha'];
    $id_beneficiario = $_POST['id_beneficiario'];
    
    $sql = "UPDATE distribucion SET fecha=?, id_beneficiario=? WHERE id_distribucion=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sii", $fecha, $id_beneficiario, $id_distribucion);

    if ($stmt->execute()) {
        header("Location: index.php?actualizado=true");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>