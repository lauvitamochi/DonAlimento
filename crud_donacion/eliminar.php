<?php
include 'conexion.php';

if (isset($_GET['id_donacion'])) {
    $id_donacion = $conn->real_escape_string($_GET['id_donacion']);
    $sql = "DELETE FROM donacion WHERE id_donacion = '$id_donacion'";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>