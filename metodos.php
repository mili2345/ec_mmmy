<?php
include("conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guardar'])) {
    $nombre = strtoupper(trim($_POST['nombre']));
    $tipo = strtoupper(trim($_POST['tipo']));
    $descripcion = strtoupper(trim($_POST['descripcion']));

    $sql = "INSERT INTO metodos (nombre, tipo, descripcion) VALUES ('$nombre', '$tipo', '$descripcion')";

    if ($conexion->query($sql)) {
        $mensaje = "✅ Método agregado correctamente";
    } else {
        $mensaje = "❌ Error al agregar método: " . $conexion->error;
    }
}

// Traer métodos existentes
$metodos = $conexion->query("SELECT * FROM metodos ORDER BY nombre ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Métodos Anticonceptivos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow">
                <div class="card-header text-center bg-info text-white">
                    <h4>Métodos Anticonceptivos</h4>
                </div>
                <div class="card-body">

                    <?php if($mensaje!=""){ ?>
                        <div class="alert alert-info text-center">
                            <?php echo $mensaje; ?>
                        </div>
                    <?php } ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tipo</label>
                            <input type="text" name="tipo" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="3"></textarea>
                        </div>

                        <button type="submit" name="guardar" class="btn btn-info w-100">Agregar Método</button>
                    </form>

                    <hr>

                    <h5>Métodos existentes:</h5>
                    <ul class="list-group">
                        <?php while($row = $metodos->fetch_assoc()){ ?>
                            <li class="list-group-item">
                                <strong><?php echo $row['nombre']; ?></strong> - <?php echo $row['tipo']; ?>
                                <br>
                                <?php echo $row['descripcion']; ?>
                            </li>
                        <?php } ?>
                    </ul>

                    <div class="text-center mt-3">
                        <a href="panel.php" class="btn btn-secondary w-50">Volver</a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>