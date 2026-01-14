<?php
include("conexion.php");

$mensaje = "";

// Guardar datos andrología
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guardar'])) {
    $id_paciente = $_POST['id_paciente'];
    $problemas_fertilidad = strtoupper(trim($_POST['problemas_fertilidad']));
    $ets_previas = strtoupper(trim($_POST['ets_previas']));
    $problemas_prostata = strtoupper(trim($_POST['problemas_prostata']));
    $medicamentos_actuales = strtoupper(trim($_POST['medicamentos_actuales']));
    $notas = strtoupper(trim($_POST['notas']));

    // Validar que el paciente sea hombre
    $verifica = $conexion->query("SELECT sexo FROM pacientes WHERE id_pacientes='$id_paciente'")->fetch_assoc();
    if ($verifica['sexo'] != 'H') {
        $mensaje = "❌ Solo se pueden registrar pacientes hombres";
    } else {
        $sql = "INSERT INTO andrologia (id_pacientes, problemas_fertilidad, ets_previas, problemas_prostata, medicamentos_actuales, notas)
                VALUES ('$id_paciente', '$problemas_fertilidad', '$ets_previas', '$problemas_prostata', '$medicamentos_actuales', '$notas')";

        if ($conexion->query($sql)) {
            $mensaje = "✅ Datos guardados correctamente";
        } else {
            $mensaje = "❌ Error al guardar los datos: " . $conexion->error;
        }
    }
}

// Traer solo pacientes hombres para el select
$pacientes = $conexion->query("SELECT id_pacientes, nombre, a_paterno, a_materno FROM pacientes WHERE sexo='H' ORDER BY nombre ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro Andrología</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow">
                <div class="card-header text-center bg-primary text-white">
                    <h4>Registro Andrología</h4>
                </div>

                <div class="card-body">

                    <?php if($mensaje!=""){ ?>
                        <div class="alert alert-info text-center">
                            <?php echo $mensaje; ?>
                        </div>
                    <?php } ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Seleccionar Paciente (Solo Hombres)</label>
                            <select name="id_paciente" class="form-control" required>
                                <option value="">-- Selecciona un paciente --</option>
                                <?php while($row = $pacientes->fetch_assoc()) { ?>
                                    <option value="<?php echo $row['id_pacientes']; ?>">
                                        <?php echo $row['nombre']." ".$row['a_paterno']." ".$row['a_materno']; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Problemas de Fertilidad</label>
                            <input type="text" name="problemas_fertilidad" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">ETS Previas</label>
                            <input type="text" name="ets_previas" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Problemas de Próstata</label>
                            <input type="text" name="problemas_prostata" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Medicamentos Actuales</label>
                            <input type="text" name="medicamentos_actuales" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Notas</label>
                            <textarea name="notas" class="form-control" rows="3"></textarea>
                        </div>

                        <button type="submit" name="guardar" class="btn btn-primary w-100">
                            Guardar Datos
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