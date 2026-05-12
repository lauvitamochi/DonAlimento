<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_donante = $_POST['id_donante'];
    $fecha = $_POST['fecha'];
    $alimento = $_POST['alimento'];
    $cantidad = $_POST['cantidad'];

    // Asegúrate de que los nombres de las columnas coincidan con los de tu tabla donacion
    $sql = "INSERT INTO donacion (id_donante, fecha, alimento, cantidad) VALUES ('$id_donante', '$fecha', '$alimento', '$cantidad')";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
