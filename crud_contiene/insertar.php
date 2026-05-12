<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verificar si las claves existen en el array POST
    if (isset($_POST['id_donacion'], $_POST['nombre_alimento'], $_POST['cantidad'])) {
        $id_donacion = $_POST['id_donacion'];
        $nombre_alimento = $_POST['nombre_alimento'];
        $cantidad = $_POST['cantidad'];

        // 1. Insertar el nuevo alimento en la tabla 'alimento'
        // Esto crea un nuevo registro y genera un nuevo id_alimento
        $sql_alimento = "INSERT INTO alimento (nombre) VALUES (?)";
        $stmt_alimento = $conn->prepare($sql_alimento);
        $stmt_alimento->bind_param("s", $nombre_alimento);
        
        if ($stmt_alimento->execute()) {
            // Obtener el ID del alimento recién insertado
            $id_alimento = $conn->insert_id;
            
            // 2. Insertar el registro en la tabla 'contiene'
            // Usamos el id_alimento que acabamos de obtener
            $sql_contiene = "INSERT INTO contiene (id_donacion, id_alimento, cantidad) VALUES (?, ?, ?)";
            $stmt_contiene = $conn->prepare($sql_contiene);
            $stmt_contiene->bind_param("iis", $id_donacion, $id_alimento, $cantidad);
            
            if ($stmt_contiene->execute()) {
                header("Location: index.php");
                exit();
            } else {
                echo "Error al insertar en contiene: " . $stmt_contiene->error;
            }
            $stmt_contiene->close();
        } else {
            echo "Error al insertar en alimento: " . $stmt_alimento->error;
        }
        $stmt_alimento->close();
    } else {
        echo "Error: Faltan datos en el formulario.";
    }
}
$conn->close();
?>