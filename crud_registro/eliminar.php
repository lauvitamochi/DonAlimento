<?php
include 'conexion.php';

if (isset($_GET['id_registro'])) {
    $id_registro = $conn->real_escape_string($_GET['id_registro']);
    $sql = "DELETE FROM registro WHERE id_registro = '$id_registro'";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>