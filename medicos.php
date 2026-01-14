<?php
include("conexion.php");

$mensaje = "";

// Validar teléfono y correo
function validarTelefono($tel){
    return preg_match("/^[0-9]{10}$/", $tel);
}

function validarCorreo($correo){
    return filter_var($correo, FILTER_VALIDATE_EMAIL);
}

// Guardar médico
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guardar'])) {
    $nombre = strtoupper(trim($_POST['nombre']));
    $especialidad = strtoupper(trim($_POST['especialidad']));
    $telefono = trim($_POST['telefono']);
    $correo = trim($_POST['correo']);

    if (!validarTelefono($telefono)) {
        $mensaje = "❌ Teléfono inválido (10 dígitos)";
    } elseif (!validarCorreo($correo)) {
        $mensaje = "❌ Correo inválido";
    } else {
        $sql = "INSERT INTO medicos (nombre, especialidad, telefono, correo)
                VALUES ('$nombre', '$especialidad', '$telefono', '$correo')";

        if ($conexion->query($sql)) {
            $mensaje = "✅ Médico registrado correctamente";
        } else {
            $mensaje = "❌ Error al registrar médico";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Médicos</title>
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
                <div class="card-header text-center bg-success text-white">
                    <h4>Registro de Médicos</h4>
                </div>

                <div class="card-body">

                    <?php if($mensaje!=""){ ?>
                        <div class="alert alert-info text-center">
                            <?php echo $mensaje; ?>
                        </div>
                    <?php } ?>

                    <!-- Formulario guardar médico -->
                    <form method="POST" onsubmit="return validarMedico()">
                        <div class="mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Especialidad</label>
                            <input type="text" name="especialidad" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="text" name="telefono" id="telefono" class="form-control" maxlength="10" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Correo</label>
                            <input type="email" name="correo" id="correo" class="form-control" required>
                        </div>

                        <button type="submit" name="guardar" class="btn btn-success w-100">
                            Guardar Médico
                        </button>
                    </form>

                    <hr>

                    <!-- Formulario eliminar médico -->
                    <form action="eliminar_medico.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Eliminar médico por correo</label>
                            <input type="email" name="correo_eliminar" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-danger w-100">
                            Eliminar Médico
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