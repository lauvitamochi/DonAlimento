<?php
include 'conexion.php';

$id_donacion = isset($_GET['id_donacion']) ? $_GET['id_donacion'] : 0;

$sql_donacion = "SELECT * FROM donacion WHERE id_donacion = ?";
$stmt = $conn->prepare($sql_donacion);
$stmt->bind_param("i", $id_donacion);
$stmt->execute();
$result_donacion = $stmt->get_result();
$registro = $result_donacion->fetch_assoc();

if (!$registro) {
    echo "Registro no encontrado.";
    exit();
}

$sql_donantes = "SELECT id_donante, nombre FROM donante";
$donantes_result = $conn->query($sql_donantes);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Donación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body { background-color: #e8f5e9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .container { max-width: 800px; }
        .card { border-radius: 15px; box-shadow: 0 6px 12px rgba(0,0,0,0.15); border: none; }
        .card-body { padding: 25px; }
        h1, h3 { color: #2e7d32; font-weight: bold; }
        .btn-custom { background-color: #66bb6a; border-color: #66bb6a; color: #ffffff; font-weight: bold; border-radius: 8px; }
        .btn-custom:hover { background-color: #5cb85c; border-color: #5cb85c; }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center p-3">
            <i class="fas fa-edit"></i> Editar Donación
        </h1>
        <div class="card">
            <div class="card-body">
                <form action="actualizar.php" method="POST">
                    <input type="hidden" name="id_donacion" value="<?php echo htmlspecialchars($registro['id_donacion']); ?>">
                    <div class="mb-3">
                        <label for="fecha" class="form-label">Fecha de Donación</label>
                        <input type="date" class="form-control" id="fecha" name="fecha" value="<?php echo htmlspecialchars($registro['fecha']); ?>" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="id_donante" class="form-label">Donante</label>
                        <select class="form-select" id="id_donante" name="id_donante" required>
                            <?php
                            if ($donantes_result && $donantes_result->num_rows > 0) {
                                while($row_donante = $donantes_result->fetch_assoc()) {
                                    $selected = ($row_donante['id_donante'] == $registro['id_donante']) ? 'selected' : '';
                                    echo "<option value='" . $row_donante['id_donante'] . "' " . $selected . ">" . $row_donante['nombre'] . "</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="alimento" class="form-label">Alimento</label>
                        <input type="text" class="form-control" id="alimento" name="alimento" value="<?php echo htmlspecialchars($registro['alimento']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="cantidad" class="form-label">Cantidad y Unidad de Medida</label>
                        <input type="text" class="form-control" id="cantidad" name="cantidad" value="<?php echo htmlspecialchars($registro['cantidad']); ?>" required>
                    </div>
                    <button type="submit" class="btn btn-custom">
                        <i class="fas fa-save"></i> Guardar Cambios
                    </button>
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>