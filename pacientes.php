<?php
include("conexion.php");

$mensaje = "";

// Validar CURP en PHP
function validarCURP($curp){
    return preg_match("/^[A-Z]{4}[0-9]{6}[HM][A-Z]{5}[0-9A-Z]{2}$/", $curp);
}

// Guardar paciente
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guardar'])) {
    $nombre = strtoupper(trim($_POST['nombre']));
    $a_paterno = strtoupper(trim($_POST['a_paterno']));
    $a_materno = strtoupper(trim($_POST['a_materno']));
    $curp = strtoupper(trim($_POST['curp']));

    if (!validarCURP($curp)) {
        $mensaje = "❌ CURP inválida";
    } else {
        $sql = "INSERT INTO pacientes (nombre, a_paterno, a_materno, curp)
                VALUES ('$nombre', '$a_paterno', '$a_materno', '$curp')";

        if ($conexion->query($sql)) {
            $mensaje = "✅ Paciente registrado correctamente";
        } else {
            $mensaje = "❌ Error al registrar paciente";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pacientes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="styles.css">

    <!-- JS -->
    <script src="script.js"></script>
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-header text-center bg-primary text-white">
                    <h4>Registro de Pacientes</h4>
                </div>

                <div class="card-body">

                    <?php if($mensaje!=""){ ?>
                        <div class="alert alert-info text-center">
                            <?php echo $mensaje; ?>
                        </div>
                    <?php } ?>

                    <form method="POST" onsubmit="return validarCURP()">

                        <div class="mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Apellido Paterno</label>
                            <input type="text" name="a_paterno" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Apellido Materno</label>
                            <input type="text" name="a_materno" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">CURP</label>
                            <input type="text" name="curp" id="curp"
                                   maxlength="18"
                                   class="form-control"
                                   required>
                        </div>

                        <button type="submit" name="guardar" class="btn btn-primary w-100">
                            Guardar Paciente
                        </button>
                    </form>

                    <hr>

                    <!-- Botón eliminar paciente -->
                    <form action="eliminar_paciente.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Eliminar paciente por CURP</label>
                            <input type="text" name="curp_eliminar" class="form-control" maxlength="18" required>
                        </div>
                        <button type="submit" class="btn btn-danger w-100">
                            Eliminar Paciente
                        </button>
                    </form>

                    <hr>

                    <!-- Botón volver al panel -->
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