<?php
include("conexion.php");

$mensaje = "";

// Guardar datos ginecológicos
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guardar'])) {
    $id_paciente = $_POST['id_paciente'];
    $menarquia = strtoupper(trim($_POST['menarquia']));
    $menopausia = strtoupper(trim($_POST['menopausia']));
    $ciclos_regulares = strtoupper(trim($_POST['ciclos_regulares']));
    $duracion_ciclo_dias = strtoupper(trim($_POST['duracion_ciclo_dias']));
    $dolor_menstrual = strtoupper(trim($_POST['dolor_menstrual']));
    $embarazo = strtoupper(trim($_POST['embarazo']));
    $partos = strtoupper(trim($_POST['partos']));
    $cesareas = strtoupper(trim($_POST['cesareas']));
    $abortos = strtoupper(trim($_POST['abortos']));
    $id_metodo = $_POST['id_metodo'];
    $ultima_citologia = strtoupper(trim($_POST['ultima_citologia']));
    $notas = strtoupper(trim($_POST['notas']));

    // Validar que el paciente sea mujer
    $verifica = $conexion->query("SELECT sexo FROM pacientes WHERE id_pacientes='$id_paciente'")->fetch_assoc();
    if ($verifica['sexo'] != 'M') {
        $mensaje = "❌ Solo se pueden registrar pacientes mujeres";
    } else {
        $sql = "INSERT INTO ginecologia (
                    id_pacientes, menarquia, menopausia, ciclos_regulares, duracion_ciclo_dias, 
                    dolor_menstrual, embarazo, partos, cesareas, abortos, Metodos_Anticonceptivos, ultima_cotologia, notas
                ) VALUES (
                    '$id_paciente', '$menarquia', '$menopausia', '$ciclos_regulares', '$duracion_ciclo_dias',
                    '$dolor_menstrual', '$embarazo', '$partos', '$cesareas', '$abortos', '$id_metodo', '$ultima_citologia', '$notas'
                )";

        if ($conexion->query($sql)) {
            $mensaje = "✅ Datos ginecológicos guardados correctamente";
        } else {
            $mensaje = "❌ Error al guardar los datos: " . $conexion->error;
        }
    }
}

// Traer solo pacientes mujeres
$pacientes = $conexion->query("SELECT id_pacientes, nombre, a_paterno, a_materno FROM pacientes WHERE sexo='M' ORDER BY nombre ASC");

// Traer métodos anticonceptivos
$metodos = $conexion->query("SELECT id_metodo, nombre FROM metodos ORDER BY nombre ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro Ginecológico</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-10">

            <div class="card shadow">
                <div class="card-header text-center bg-danger text-white">
                    <h4>Registro Ginecológico</h4>
                </div>

                <div class="card-body">

                    <?php if($mensaje!=""){ ?>
                        <div class="alert alert-info text-center">
                            <?php echo $mensaje; ?>
                        </div>
                    <?php } ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Seleccionar Paciente (Solo Mujeres)</label>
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
                            <label class="form-label">Menarquia</label>
                            <input type="text" name="menarquia" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Menopausia</label>
                            <input type="text" name="menopausia" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ciclos Regulares</label>
                            <input type="text" name="ciclos_regulares" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Duración Ciclo (días)</label>
                            <input type="text" name="duracion_ciclo_dias" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Dolor Menstrual</label>
                            <input type="text" name="dolor_menstrual" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Embarazo</label>
                            <input type="text" name="embarazo" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Partos</label>
                            <input type="text" name="partos" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Cesáreas</label>
                            <input type="text" name="cesareas" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Abortos</label>
                            <input type="text" name="abortos" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Método Anticonceptivo</label>
                            <select name="id_metodo" class="form-control" required>
                                <option value="">-- Selecciona un método --</option>
                                <?php while($row = $metodos->fetch_assoc()) { ?>
                                    <option value="<?php echo $row['id_metodo']; ?>">
                                        <?php echo $row['nombre']; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Última Citología</label>
                            <input type="text" name="ultima_citologia" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Notas</label>
                            <textarea name="notas" class="form-control" rows="3"></textarea>
                        </div>

                        <button type="submit" name="guardar" class="btn btn-danger w-100">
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