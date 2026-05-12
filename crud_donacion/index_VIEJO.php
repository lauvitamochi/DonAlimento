<?php
include 'conexion.php'; 

$sql_donantes = "SELECT id_donante, nombre FROM donante";
$donantes_result = $conn->query($sql_donantes);

$sql_donaciones = "SELECT d.id_donacion, d.fecha, t.nombre AS nombre_donante, d.alimento, d.cantidad 
                   FROM donacion d 
                   INNER JOIN donante t ON d.id_donante = t.id_donante";
$donaciones_result = $conn->query($sql_donaciones);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Donaciones</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body { background-color: #e8f5e9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .container { max-width: 1200px; }
        .card { border-radius: 15px; box-shadow: 0 6px 12px rgba(0,0,0,0.15); transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out; border: none; }
        .card:hover { transform: translateY(-8px); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
        .card-body { padding: 25px; }
        h1, h3 { color: #2e7d32; font-weight: bold; }
        .icon-header { font-size: 2.5rem; color: #2e7d32; }
        .btn-custom { background-color: #66bb6a; border-color: #66bb6a; color: #ffffff; font-weight: bold; border-radius: 8px; padding: 10px 20px; transition: background-color 0.2s, border-color 0.2s; }
        .btn-custom:hover { background-color: #5cb85c; border-color: #5cb85c; }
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
            <i class="fas fa-hand-holding-heart icon-header"></i> Gestión de Donaciones
        </h1>
        <div class="row">
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h3 class="my-3">Registrar Nueva Donación</h3>
                        <form action="insertar.php" method="POST">
                            <div class="mb-3">
                                <label for="fecha" class="form-label">Fecha de Donación</label>
                                <input type="date" class="form-control" id="fecha" name="fecha" required min="<?php echo date('Y-m-d'); ?>">
                            </div>
                            <div class="mb-3">
                                <label for="id_donante" class="form-label">Donante</label>
                                <select class="form-select" id="id_donante" name="id_donante" required>
                                    <option value="">Seleccione un Donante</option>
                                    <?php
                                    if ($donantes_result && $donantes_result->num_rows > 0) {
                                        while($row_donante = $donantes_result->fetch_assoc()) {
                                            echo "<option value='" . $row_donante['id_donante'] . "'>" . $row_donante['nombre'] . "</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="alimento" class="form-label">Alimento</label>
                                <input type="text" class="form-control" id="alimento" name="alimento" required>
                            </div>
                            <div class="mb-3">
                                <label for="cantidad" class="form-label">Cantidad y Unidad de Medida</label>
                                <input type="text" class="form-control" id="cantidad" name="cantidad" placeholder="Ej: 10 kg, 5 litros" required>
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
                        <h3 class="my-3">Donaciones Registradas</h3>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">ID Donación</th>
                                        <th scope="col">Fecha</th>
                                        <th scope="col">Donante</th>
                                        <th scope="col">Alimento</th>
                                        <th scope="col">Cantidad</th>
                                        <th scope="col">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($donaciones_result && $donaciones_result->num_rows > 0) {
                                        while($row = $donaciones_result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $row["id_donacion"] . "</td>";
                                            echo "<td>" . $row["fecha"] . "</td>";
                                            echo "<td>" . $row["nombre_donante"] . "</td>";
                                            echo "<td>" . $row["alimento"] . "</td>";
                                            echo "<td>" . $row["cantidad"] . "</td>";
                                            echo "<td>
                                                <a href='editar.php?id_donacion=" . $row["id_donacion"] . "' class='btn btn-edit btn-sm'>
                                                    <i class='fas fa-pen'></i> Editar
                                                </a>
                                                <a href='eliminar.php?id_donacion=" . $row["id_donacion"] . "' class='btn btn-delete btn-sm'>
                                                    <i class='fas fa-trash-alt'></i> Eliminar
                                                </a>
                                            </td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='6'>No hay donaciones registradas</td></tr>";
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