<?php
// Incluye el archivo de conexión que está en la misma carpeta
include 'conexion.php'; 

// Obtener los datos para el menú desplegable de Donaciones
$sql_donaciones = "SELECT id_donacion FROM donacion";
$donaciones_result = $conn->query($sql_donaciones);

// Obtener los datos para el menú desplegable de Alimentos
$sql_alimentos = "SELECT id_donacion, alimento FROM donacion";
$alimentos_result = $conn->query($sql_alimentos);

// Obtener los registros existentes de la tabla 'contiene'
$sql_contiene = "SELECT c.id_contiene, c.id_donacion, d.alimento, c.cantidad
                 FROM contiene c
                 INNER JOIN donacion d ON c.id_donacion = d.id_donacion";
$contiene_result = $conn->query($sql_contiene);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Contiene</title>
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
            <i class="fas fa-box-open icon-header"></i> Gestión de Contiene
        </h1>
        <div class="row">
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h3 class="my-3">Registrar Nuevo Registro</h3>
                        <form action="insertar.php" method="POST">
                            <div class="mb-3">
                                <label for="id_donacion" class="form-label">ID de Donación</label>
                                <select class="form-select" id="id_donacion" name="id_donacion" required>
                                    <option value="">Seleccione un ID de Donación</option>
                                    <?php
                                    if ($donaciones_result && $donaciones_result->num_rows > 0) {
                                        while($row_donacion = $donaciones_result->fetch_assoc()) {
                                            echo "<option value='" . $row_donacion['id_donacion'] . "'>" . $row_donacion['id_donacion'] . "</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="id_alimento" class="form-label">Alimento</label>
                                <select class="form-select" id="id_alimento" name="id_alimento" required>
                                    <option value="">Seleccione un Alimento</option>
                                    <?php
                                    if ($alimentos_result && $alimentos_result->num_rows > 0) {
                                        while($row_alimento = $alimentos_result->fetch_assoc()) {
                                            echo "<option value='" . $row_alimento['id_donacion'] . "'>" . $row_alimento['alimento'] . "</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="cantidad" class="form-label">Cantidad</label>
                                <input type="number" class="form-control" id="cantidad" name="cantidad" required>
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
                                        <th scope="col">ID Contiene</th>
                                        <th scope="col">ID Donación</th>
                                        <th scope="col">Alimento</th>
                                        <th scope="col">Cantidad</th>
                                        <th scope="col">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($contiene_result && $contiene_result->num_rows > 0) {
                                        while($row = $contiene_result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $row["id_contiene"] . "</td>";
                                            echo "<td>" . $row["id_donacion"] . "</td>";
                                            echo "<td>" . $row["alimento"] . "</td>";
                                            echo "<td>" . $row["cantidad"] . "</td>";
                                            echo "<td>
                                                <a href='editar.php?id_contiene=" . $row["id_contiene"] . "' class='btn btn-edit btn-sm'>
                                                    <i class='fas fa-pen'></i> Editar
                                                </a>
                                                <a href='eliminar.php?id_contiene=" . $row["id_contiene"] . "' class='btn btn-delete btn-sm'>
                                                    <i class='fas fa-trash-alt'></i> Eliminar
                                                </a>
                                            </td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='5'>No hay registros en la tabla 'contiene'</td></tr>";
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