<?php
include 'conexion.php';

$id_donante = isset($_GET['id_donante']) ? $_GET['id_donante'] : '';

if ($id_donante == '') {
    die("ID de donante no especificado.");
}

$sql_select = "SELECT * FROM donante WHERE id_donante = $id_donante";
$result_select = $conn->query($sql_select);
$donante = $result_select->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $tipo = $_POST['tipo'];
    $telefono = $_POST['telefono'];
    $dui = $_POST['dui'];
    $alimento = $_POST['alimento'];

    $sql_update = "UPDATE donante SET nombre='$nombre', tipo='$tipo', telefono='$telefono', dui='$dui', alimento='$alimento' WHERE id_donante=$id_donante";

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
    <title>Editar Donante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body { background-color: #fff3e0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .container { max-width: 800px; }
        .card { border-radius: 15px; box-shadow: 0 6px 12px rgba(0,0,0,0.15); border: none; }
        .card-body { padding: 25px; }
        h1 { color: #e65100; font-weight: bold; }
        .btn-custom { background-color: #ff9800; border-color: #ff9800; color: #ffffff; font-weight: bold; border-radius: 8px; padding: 10px 20px; transition: background-color 0.2s, border-color 0.2s; }
        .btn-custom:hover { background-color: #fb8c00; border-color: #fb8c00; }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-body">
                <h1 class="text-center my-3">Editar Donante</h1>
                <form action="editar.php?id_donante=<?php echo htmlspecialchars($id_donante); ?>" method="POST">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($donante['nombre']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="tipo" class="form-label">Tipo</label>
                        <input type="text" class="form-control" id="tipo" name="tipo" value="<?php echo htmlspecialchars($donante['tipo']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="text" class="form-control" id="telefono" name="telefono" maxlength="10" value="<?php echo htmlspecialchars($donante['telefono']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="dui" class="form-label">DUI</label>
                        <input type="text" class="form-control" id="dui" name="dui" maxlength="9" value="<?php echo htmlspecialchars($donante['dui']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="alimento" class="form-label">Alimento</label>
                        <input type="text" class="form-control" id="alimento" name="alimento" value="<?php echo htmlspecialchars($donante['alimento']); ?>">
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