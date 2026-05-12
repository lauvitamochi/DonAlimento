<?php
include 'conexion.php';

$id_distribucion = isset($_GET['id_distribucion']) ? $_GET['id_distribucion'] : 0;

$sql_distribucion = "SELECT * FROM distribucion WHERE id_distribucion = ?";
$stmt = $conn->prepare($sql_distribucion);
$stmt->bind_param("i", $id_distribucion);
$stmt->execute();
$result_distribucion = $stmt->get_result();
$registro = $result_distribucion->fetch_assoc();

if (!$registro) {
    echo "Registro no encontrado.";
    exit();
}

$sql_beneficiarios = "SELECT id_beneficiario, nombre FROM beneficiario";
$beneficiarios_result = $conn->query($sql_beneficiarios);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Distribución</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body { background-color: #fce4ec; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .container { max-width: 800px; }
        .card { border-radius: 15px; box-shadow: 0 6px 12px rgba(0,0,0,0.15); border: none; }
        .card-body { padding: 25px; }
        h1, h3 { color: #8e24aa; font-weight: bold; }
        .btn-custom { background-color: #ba68c8; border-color: #ba68c8; color: #ffffff; font-weight: bold; border-radius: 8px; }
        .btn-custom:hover { background-color: #ab47bc; border-color: #ab47bc; }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center p-3">
            <i class="fas fa-edit"></i> Editar Registro
        </h1>
        <div class="card">
            <div class="card-body">
                <form action="actualizar.php" method="POST">
                    <input type="hidden" name="id_distribucion" value="<?php echo htmlspecialchars($registro['id_distribucion']); ?>">
                    <div class="mb-3">
                        <label for="fecha" class="form-label">Fecha de Distribución</label>
                        <input type="date" class="form-control" id="fecha" name="fecha" value="<?php echo htmlspecialchars($registro['fecha']); ?>" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="id_beneficiario" class="form-label">Beneficiario</label>
                        <select class="form-select" id="id_beneficiario" name="id_beneficiario" required>
                            <?php
                            if ($beneficiarios_result && $beneficiarios_result->num_rows > 0) {
                                while($row_beneficiario = $beneficiarios_result->fetch_assoc()) {
                                    $selected = ($row_beneficiario['id_beneficiario'] == $registro['id_beneficiario']) ? 'selected' : '';
                                    echo "<option value='" . $row_beneficiario['id_beneficiario'] . "' " . $selected . ">" . $row_beneficiario['nombre'] . "</option>";
                                }
                            }
                            ?>
                        </select>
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