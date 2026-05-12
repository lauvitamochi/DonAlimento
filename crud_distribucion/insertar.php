<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fecha = $_POST['fecha'];
    $id_beneficiario = $_POST['id_beneficiario'];
    
    $sql = "INSERT INTO distribucion (fecha, id_beneficiario) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $fecha, $id_beneficiario);

    if ($stmt->execute()) {
        header("Location: index.php?insertado=true");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
    
    $stmt->close();
    $conn->close();
}
?>