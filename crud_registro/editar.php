<?php
include 'conexion.php';

if (isset($_GET['id_registro'])) {
    $id_registro = $conn->real_escape_string($_GET['id_registro']);
    $sql = "SELECT * FROM registro WHERE id_registro = '$id_registro'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        echo "No se encontró el registro.";
        exit();
    }
} else {
    echo "ID de registro no especificado.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Registro de Distribución</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center p-3">Editar Registro de Distribución</h1>
        <form action="actualizar.php" method="POST">
            <input type="hidden" name="id_registro" value="<?php echo $row['id_registro']; ?>">
            <div class="mb-3">
                <label for="id_distribucion" class="form-label">ID de Distribución</label>
                <input type="number" class="form-control" id="id_distribucion" name="id_distribucion" value="<?php echo $row['id_distribucion']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="id_alimento" class="form-label">ID de Alimento</label>
                <input type="number" class="form-control" id="id_alimento" name="id_alimento" value="<?php echo $row['id_alimento']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="cantidad" class="form-label">Cantidad</label>
                <input type="number" class="form-control" id="cantidad" name="cantidad" value="<?php echo $row['cantidad']; ?>" required>
            </div>
            <button type="submit" class="btn btn-success">Actualizar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>