<?php
include 'conexion.php';

$id_contiene = isset($_GET['id_contiene']) ? $_GET['id_contiene'] : 0;

$sql_contiene = "SELECT * FROM contiene WHERE id_contiene = ?";
$stmt = $conn->prepare($sql_contiene);
$stmt->bind_param("i", $id_contiene);
$stmt->execute();
$result_contiene = $stmt->get_result();
$registro = $result_contiene->fetch_assoc();

if (!$registro) {
    echo "Registro no encontrado.";
    exit();
}

$sql_donaciones = "SELECT id_donacion FROM donacion";
$donaciones_result = $conn->query($sql_donaciones);

$sql_alimentos = "SELECT id_alimento, nombre_alimento FROM alimento";
$alimentos_result = $conn->query($sql_alimentos);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Contiene</title>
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
                    <input type="hidden" name="id_contiene" value="<?php echo htmlspecialchars($registro['id_contiene']); ?>">
                    <div class="mb-3">
                        <label for="id_donacion" class="form-label">ID de Donación</label>
                        <select class="form-select" id="id_donacion" name="id_donacion" required>
                            <?php
                            if ($donaciones_result && $donaciones_result->num_rows > 0) {
                                while($row_donacion = $donaciones_result->fetch_assoc()) {
                                    $selected = ($row_donacion['id_donacion'] == $registro['id_donacion']) ? 'selected' : '';
                                    echo "<option value='" . $row_donacion['id_donacion'] . "' " . $selected . ">" . $row_donacion['id_donacion'] . "</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="id_alimento" class="form-label">Alimento</label>
                        <select class="form-select" id="id_alimento" name="id_alimento" required>
                            <?php
                            if ($alimentos_result && $alimentos_result->num_rows > 0) {
                                while($row_alimento = $alimentos_result->fetch_assoc()) {
                                    $selected = ($row_alimento['id_alimento'] == $registro['id_alimento']) ? 'selected' : '';
                                    echo "<option value='" . $row_alimento['id_alimento'] . "' " . $selected . ">" . $row_alimento['nombre_alimento'] . "</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="cantidad" class="form-label">Cantidad</label>
                        <input type="number" class="form-control" id="cantidad" name="cantidad" value="<?php echo htmlspecialchars($registro['cantidad']); ?>" required>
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