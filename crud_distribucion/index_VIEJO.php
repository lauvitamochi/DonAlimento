<?php
include 'conexion.php'; 

$sql_beneficiarios = "SELECT id_beneficiario, nombre FROM beneficiario";
$beneficiarios_result = $conn->query($sql_beneficiarios);

$sql_distribucion = "SELECT d.id_distribucion, d.fecha, b.nombre AS nombre_beneficiario 
                     FROM distribucion d 
                     INNER JOIN beneficiario b ON d.id_beneficiario = b.id_beneficiario";
$distribucion_result = $conn->query($sql_distribucion);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Distribución</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body { background-color: #fce4ec; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .container { max-width: 1200px; }
        .card { border-radius: 15px; box-shadow: 0 6px 12px rgba(0,0,0,0.15); transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out; border: none; }
        .card:hover { transform: translateY(-8px); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
        .card-body { padding: 25px; }
        h1, h3 { color: #8e24aa; font-weight: bold; }
        .icon-header { font-size: 2.5rem; color: #8e24aa; }
        .btn-custom { background-color: #ba68c8; border-color: #ba68c8; color: #ffffff; font-weight: bold; border-radius: 8px; padding: 10px 20px; transition: background-color 0.2s, border-color 0.2s; }
        .btn-custom:hover { background-color: #ab47bc; border-color: #ab47bc; }
        .btn-edit { background-color: #ffc107; border-color: #ffc107; color: #333; font-weight: bold; border-radius: 5px; }
        .btn-edit:hover { background-color: #e0a800; border-color: #d39e00; }
        .btn-delete { background-color: #dc3545; border-color: #dc3545; color: #ffffff; font-weight: bold; border-radius: 5px; }
        .btn-delete:hover { background-color: #c82333; border-color: #bd2130; }
        .btn-secondary { background-color: #757575; border-color: #757575; }
        .btn-secondary:hover { background-color: #9e9e9e; border-color: #9e9e9e; }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center p-3">
            <i class="fas fa-truck icon-header"></i> Gestión de Distribución
        </h1>
        <div class="row">
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h3 class="my-3">Registrar Nueva Distribución</h3>
                        <form action="insertar.php" method="POST">
                            <div class="mb-3">
                                <label for="fecha" class="form-label">Fecha de Distribución</label>
                                <input type="date" class="form-control" id="fecha" name="fecha" required min="<?php echo date('Y-m-d'); ?>">
                            </div>
                            <div class="mb-3">
                                <label for="id_beneficiario" class="form-label">Beneficiario</label>
                                <select class="form-select" id="id_beneficiario" name="id_beneficiario" required>
                                    <option value="">Seleccione un Beneficiario</option>
                                    <?php
                                    if ($beneficiarios_result && $beneficiarios_result->num_rows > 0) {
                                        while($row_beneficiario = $beneficiarios_result->fetch_assoc()) {
                                            echo "<option value='" . $row_beneficiario['id_beneficiario'] . "'>" . $row_beneficiario['nombre'] . "</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-custom">
                                <i class="fas fa-plus"></i> Registrar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h3 class="my-3">Registros Existentes</h3>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">ID Distribución</th>
                                        <th scope="col">Fecha</th>
                                        <th scope="col">Beneficiario</th>
                                        <th scope="col">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($distribucion_result && $distribucion_result->num_rows > 0) {
                                        while($row = $distribucion_result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $row["id_distribucion"] . "</td>";
                                            echo "<td>" . $row["fecha"] . "</td>";
                                            echo "<td>" . $row["nombre_beneficiario"] . "</td>";
                                            echo "<td>
                                                <a href='editar.php?id_distribucion=" . $row["id_distribucion"] . "' class='btn btn-edit btn-sm'>
                                                    <i class='fas fa-pen'></i> Editar
                                                </a>
                                                <a href='eliminar.php?id_distribucion=" . $row["id_distribucion"] . "' class='btn btn-delete btn-sm'>
                                                    <i class='fas fa-trash-alt'></i> Eliminar
                                                </a>
                                            </td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='4'>No hay distribuciones registradas</td></tr>";
                                    }
                                    $conn->close();
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-4">
            <a href="../index.html" class="btn btn-secondary btn-lg">Volver a Inicio</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>