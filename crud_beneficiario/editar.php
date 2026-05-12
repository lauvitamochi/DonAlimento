<?php
include 'conexion.php';

$id_beneficiario = isset($_GET['id_beneficiario']) ? $_GET['id_beneficiario'] : '';

if ($id_beneficiario == '') {
    die("ID de beneficiario no especificado.");
}

$sql_select = "SELECT * FROM beneficiario WHERE id_beneficiario = $id_beneficiario";
$result_select = $conn->query($sql_select);
$beneficiario = $result_select->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $direccion = $_POST['direccion'];
    $telefono = $_POST['telefono'];

    $sql_update = "UPDATE beneficiario SET nombre='$nombre', direccion='$direccion', telefono='$telefono' WHERE id_beneficiario=$id_beneficiario";

    if ($conn->query($sql_update) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error al actualizar registro: " . $conn->error;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Beneficiario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body { background-color: #e8f5e9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .container { max-width: 800px; }
        .card { border-radius: 15px; box-shadow: 0 6px 12px rgba(0,0,0,0.15); border: none; }
        .card-body { padding: 25px; }
        h1 { color: #2e7d32; font-weight: bold; }
        .btn-custom { background-color: #43a047; border-color: #43a047; color: #ffffff; font-weight: bold; border-radius: 8px; padding: 10px 20px; transition: background-color 0.2s, border-color 0.2s; }
        .btn-custom:hover { background-color: #2e7d32; border-color: #2e7d32; }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-body">
                <h1 class="text-center my-3">Editar Beneficiario</h1>
                <form action="editar.php?id_beneficiario=<?php echo htmlspecialchars($id_beneficiario); ?>" method="POST">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($beneficiario['nombre']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="direccion" class="form-label">Dirección</label>
                        <input type="text" class="form-control" id="direccion" name="direccion" value="<?php echo htmlspecialchars($beneficiario['direccion']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="text" class="form-control" id="telefono" name="telefono" maxlength="14" value="<?php echo htmlspecialchars($beneficiario['telefono']); ?>" required>
                    </div>
                    <button type="submit" class="btn btn-custom mt-3">
                        <i class="fas fa-save"></i> Guardar Cambios
                    </button>
                    <a href="index.php" class="btn btn-secondary mt-3">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>