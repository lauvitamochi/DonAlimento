<?php
// Incluye el archivo de conexión a la base de datos
include 'conexion.php';

// Verifica que el formulario haya sido enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Escapa los datos para prevenir inyección SQL
    $id_donante = $conn->real_escape_string($_POST['id_donante']);
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $tipo = $conn->real_escape_string($_POST['tipo']);
    $telefono = $conn->real_escape_string($_POST['telefono']);
    $dui = $conn->real_escape_string($_POST['dui']);
    $alimento = $conn->real_escape_string($_POST['alimento']);

    // Validar la longitud del teléfono (máximo 14 caracteres)
    if (strlen($telefono) > 14) {
        echo "Error: El número de teléfono no puede tener más de 14 caracteres.";
        exit();
    }
    
    // Validar la longitud del DUI (máximo 10 caracteres)
    if (strlen($dui) > 10) {
        echo "Error: El número de DUI no puede tener más de 10 caracteres.";
        exit();
    }

    // Crea la consulta SQL para actualizar los datos del donante
    $sql = "UPDATE donante SET 
            nombre = '$nombre',
            tipo = '$tipo',
            telefono = '$telefono',
            dui = '$dui',
            alimento = '$alimento'
            WHERE id_donante = '$id_donante'";

    if ($conn->query($sql) === TRUE) {
        // La redirección debe ser después de cerrar la conexión
        // para asegurar que el script termine correctamente.
    } else {
        echo "Error al actualizar donante: " . $conn->error;
        exit();
    }

    // Cierra la conexión a la base de datos
    $conn->close();

    // Redirecciona de vuelta a la página principal
    header("Location: index.php");
    exit();
} else {
    // Si no se envió el formulario, muestra un error
    echo "ID de donante no especificado.";
}
?>