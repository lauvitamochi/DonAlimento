<?php
include 'conexion.php';

// Verificar si se ha recibido el ID del alimento
if (isset($_GET['id_alimento'])) {
    $id_alimento = $_GET['id_alimento'];

    // Obtener los datos del alimento con el ID proporcionado
    $sql = "SELECT * FROM alimento WHERE id_alimento = '$id_alimento'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $nombre = $row['nombre'];
        $descripcion = $row['descripcion'];
        $fecha_caducidad = $row['fecha_caducidad'];
    } else {
        echo "No se encontró el alimento.";
        exit();
    }
} else {
    echo "ID de alimento no especificado.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Alimento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center p-3">Editar Alimento</h1>
        <form action="actualizar.php" method="POST">
            <input type="hidden" name="id_alimento" value="<?php echo $id_alimento; ?>">
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre del Alimento</label>
                <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo $nombre; ?>" required>
            </div>
            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <input type="text" class="form-control" id="descripcion" name="descripcion" value="<?php echo $descripcion; ?>" required>
            </div>
            <div class="mb-3">
                <label for="fecha_caducidad" class="form-label">Fecha de Caducidad</label>
                <input type="date" class="form-control" id="fecha_caducidad" name="fecha_caducidad" value="<?php echo $fecha_caducidad; ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>