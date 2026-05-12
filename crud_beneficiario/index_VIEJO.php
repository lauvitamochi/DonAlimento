<?php
include 'conexion.php';

// Obtener todos los registros de la tabla 'beneficiario'
$sql = "SELECT id_beneficiario, nombre, direccion, telefono FROM beneficiario";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Beneficiarios</title>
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
        .btn-custom { background-color: #43a047; border-color: #43a047; color: #ffffff; font-weight: bold; border-radius: 8px; padding: 10px 20px; transition: background-color 0.2s, border-color 0.2s; }
        .btn-custom:hover { background-color: #2e7d32; border-color: #2e7d32; }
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
            <i class="fas fa-users icon-header"></i> Gestión de Beneficiarios
        </h1>
        <div class="row">
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h3 class="my-3">Registrar Nuevo Beneficiario</h3>
                        <form action="insertar.php" method="POST">
                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" required>
                            </div>
                            <div class="mb-3">
                                <label for="direccion" class="form-label">Dirección</label>
                                <input type="text" class="form-control" id="direccion" name="direccion" required>
                            </div>
                            <div class="mb-3">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input type="text" class="form-control" id="telefono" name="telefono" maxlength="14" required>
                            </div>
                            <button type="submit" class="btn btn-custom">
                                <i class="fas fa-plus"></i> Registrar Beneficiario
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h3 class="my-3">Beneficiarios Registrados</h3>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">ID</th>
                                        <th scope="col">Nombre</th>
                                        <th scope="col">Dirección</th>
                                        <th scope="col">Teléfono</th>
                                        <th scope="col">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($result && $result->num_rows > 0) {
                                        while($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $row["id_beneficiario"] . "</td>";
                                            echo "<td>" . $row["nombre"] . "</td>";
                                            echo "<td>" . $row["direccion"] . "</td>";
                                            echo "<td>" . $row["telefono"] . "</td>";
                                            echo "<td>
                                                <a href='editar.php?id_beneficiario=" . $row["id_beneficiario"] . "' class='btn btn-edit btn-sm'>
                                                    <i class='fas fa-pen'></i> Editar
                                                </a>
                                                <a href='eliminar.php?id_beneficiario=" . $row["id_beneficiario"] . "' class='btn btn-delete btn-sm'>
                                                    <i class='fas fa-trash-alt'></i> Eliminar
                                                </a>
                                            </td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='5'>No hay beneficiarios registrados</td></tr>";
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