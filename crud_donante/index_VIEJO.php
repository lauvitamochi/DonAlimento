<?php
include 'conexion.php';

// Obtener todos los registros de la tabla 'donante'
$sql = "SELECT id_donante, nombre, tipo, telefono, dui FROM donante";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Donantes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body { background-color: #fff3e0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .container { max-width: 1200px; }
        .card { border-radius: 15px; box-shadow: 0 6px 12px rgba(0,0,0,0.15); transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out; border: none; }
        .card:hover { transform: translateY(-8px); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
        .card-body { padding: 25px; }
        h1, h3 { color: #e65100; font-weight: bold; }
        .icon-header { font-size: 2.5rem; color: #e65100; }
        .btn-custom { background-color: #ff9800; border-color: #ff9800; color: #ffffff; font-weight: bold; border-radius: 8px; padding: 10px 20px; transition: background-color 0.2s, border-color 0.2s; }
        .btn-custom:hover { background-color: #fb8c00; border-color: #fb8c00; }
        .btn-edit { background-color: #ffb300; border-color: #ffb300; color: #333; font-weight: bold; border-radius: 5px; }
        .btn-edit:hover { background-color: #ffa000; border-color: #ff8f00; }
        .btn-delete { background-color: #dc3545; border-color: #dc3545; color: #ffffff; font-weight: bold; border-radius: 5px; }
        .btn-delete:hover { background-color: #c82333; border-color: #bd2130; }
        .btn-secondary { background-color: #757575; border-color: #757575; }
        .btn-secondary:hover { background-color: #9e9e9e; border-color: #9e9e9e; }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center p-3">
            <i class="fas fa-hand-holding-usd icon-header"></i> Gestión de Donantes
        </h1>
        <div class="row">
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h3 class="my-3">Registrar Nuevo Donante</h3>
                        <form action="insertar.php" method="POST">
                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" required>
                            </div>
                            <div class="mb-3">
                                <label for="tipo" class="form-label">Tipo (Jurídico o Natural)</label>
                                <input type="text" class="form-control" id="tipo" name="tipo" required>
                            </div>
                            <div class="mb-3">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input type="text" class="form-control" id="telefono" name="telefono" maxlength="10" required>
                            </div>
                            <div class="mb-3">
                                <label for="dui" class="form-label">DUI</label>
                                <input type="text" class="form-control" id="dui" name="dui" maxlength="9" required>
                            </div>
                            <div class="mb-3">
                                <label for="alimento" class="form-label">Alimento</label>
                                <input type="text" class="form-control" id="alimento" name="alimento">
                            </div>
                            <button type="submit" class="btn btn-custom">
                                <i class="fas fa-plus"></i> Registrar Donante
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h3 class="my-3">Donantes Registrados</h3>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">ID</th>
                                        <th scope="col">Nombre</th>
                                        <th scope="col">Tipo</th>
                                        <th scope="col">Teléfono</th>
                                        <th scope="col">DUI</th>
                                        <th scope="col">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($result && $result->num_rows > 0) {
                                        while($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $row["id_donante"] . "</td>";
                                            echo "<td>" . $row["nombre"] . "</td>";
                                            echo "<td>" . $row["tipo"] . "</td>";
                                            echo "<td>" . $row["telefono"] . "</td>";
                                            echo "<td>" . $row["dui"] . "</td>";
                                            echo "<td>
                                                <a href='editar.php?id_donante=" . $row["id_donante"] . "' class='btn btn-edit btn-sm'>
                                                    <i class='fas fa-pen'></i> Editar
                                                </a>
                                                <a href='eliminar.php?id_donante=" . $row["id_donante"] . "' class='btn btn-delete btn-sm'>
                                                    <i class='fas fa-trash-alt'></i> Eliminar
                                                </a>
                                            </td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='6'>No hay donantes registrados</td></tr>";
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