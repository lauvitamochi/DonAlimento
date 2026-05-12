<?php
include 'conexion.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Registros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background-color: #eceff1; /* Gris muy suave */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container {
            max-width: 1000px;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
            border: none;
        }
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        .card-body {
            padding: 25px;
        }
        h1, h3 {
            color: #455a64; /* Gris oscuro para los títulos */
            font-weight: bold;
        }
        .btn-custom {
            background-color: #455a64; /* Gris oscuro para el botón de registro */
            border-color: #455a64;
            color: #ffffff;
            font-weight: bold;
            border-radius: 8px;
            padding: 10px 20px;
            transition: background-color 0.2s, border-color 0.2s;
        }
        .btn-custom:hover {
            background-color: #607d8b;
            border-color: #607d8b;
        }
        .btn-edit {
            background-color: #ffc107; /* Amarillo para editar */
            border-color: #ffc107;
            color: #333;
            font-weight: bold;
            border-radius: 5px;
        }
        .btn-edit:hover {
            background-color: #e0a800;
            border-color: #d39e00;
        }
        .btn-delete {
            background-color: #dc3545; /* Rojo para eliminar */
            border-color: #dc3545;
            color: #ffffff;
            font-weight: bold;
            border-radius: 5px;
        }
        .btn-delete:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }
        .icon-header {
            font-size: 2.5rem;
            color: #455a64;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center p-3">
            <i class="fas fa-clipboard-list icon-header"></i> Gestión de Registros
        </h1>
        <div class="row">
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h3 class="my-3">Registrar Nuevo Movimiento</h3>
                        <form action="insertar.php" method="POST">
                            <div class="mb-3">
                                <label for="id_distribucion" class="form-label">ID de Distribución</label>
                                <input type="number" class="form-control" id="id_distribucion" name="id_distribucion" required>
                            </div>
                            <div class="mb-3">
                                <label for="cantidad" class="form-label">Cantidad</label>
                                <input type="number" class="form-control" id="cantidad" name="cantidad" required>
                            </div>
                            <div class="mb-3">
                                <label for="id_alimento" class="form-label">ID de Alimento</label>
                                <input type="number" class="form-control" id="id_alimento" name="id_alimento" required>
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
                        <h3 class="my-3">Movimientos Registrados</h3>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">ID Registro</th>
                                        <th scope="col">ID Distribución</th>
                                        <th scope="col">Cantidad</th>
                                        <th scope="col">ID Alimento</th>
                                        <th scope="col">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT id_registro, id_distribucion, cantidad, id_alimento FROM registro";
                                    $result = $conn->query($sql);

                                    if ($result->num_rows > 0) {
                                        while($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $row["id_registro"] . "</td>";
                                            echo "<td>" . $row["id_distribucion"] . "</td>";
                                            echo "<td>" . $row["cantidad"] . "</td>";
                                            echo "<td>" . $row["id_alimento"] . "</td>";
                                            echo "<td>
                                                <a href='editar.php?id_registro=" . $row["id_registro"] . "' class='btn btn-edit btn-sm'>
                                                    <i class='fas fa-pen'></i> Editar
                                                </a>
                                                <a href='eliminar.php?id_registro=" . $row["id_registro"] . "' class='btn btn-delete btn-sm'>
                                                    <i class='fas fa-trash-alt'></i> Eliminar
                                                </a>
                                            </td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='5'>No hay registros</td></tr>";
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