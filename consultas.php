<?php
include("conexion.php");

$mensaje = "";

// Guardar consulta
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guardar'])) {
    $id_cita = $_POST['id_cita'];
    $id_paciente = $_POST['id_paciente'];
    $id_medico = $_POST['id_medico'];
    $fecha = $_POST['fecha'];
    $motivo_consulta = strtoupper(trim($_POST['motivo_consulta']));
    $signos_vitales = strtoupper(trim($_POST['signos_vitales']));
    $examen_fisico = strtoupper(trim($_POST['examen_fisico']));
    $diagnostico = strtoupper(trim($_POST['diagnostico']));
    $tratamiento = strtoupper(trim($_POST['tratamiento']));
    $receta = strtoupper(trim($_POST['receta']));
    $recomendaciones = strtoupper(trim($_POST['recomendaciones']));

    $sql = "INSERT INTO consultas 
            (id_cita, id_pacientes, id_medicos, fecha, motivo_consulta, signos_vitales, examen_fisico, diagnostico, tratamiento, receta, recomendaciones)
            VALUES ('$id_cita', '$id_paciente', '$id_medico', '$fecha', '$motivo_consulta', '$signos_vitales', '$examen_fisico', '$diagnostico', '$tratamiento', '$receta', '$recomendaciones')";
    
    if (mysqli_query($conexion, $sql)) {
        $mensaje = "Consulta registrada correctamente.";
    } else {
        $mensaje = "Error al guardar: " . mysqli_error($conexion);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Consulta</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #c3ecff, #f6f9ff);
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .form-container {
            background: #fff;
            padding: 35px 40px;
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 700px;
            transition: all 0.3s ease;
        }

        .form-container:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
            font-weight: 600;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: 500;
            color: #555;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px 15px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: #f9f9f9;
        }

        input:focus, textarea:focus, select:focus {
            border-color: #4CAF50;
            background: #fff;
            outline: none;
            box-shadow: 0 0 8px rgba(76, 175, 80, 0.3);
        }

        textarea {
            resize: vertical;
        }

        .button-group {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .boton {
            flex: 1 1 48%;
            padding: 14px 0;
            font-size: 16px;
            font-weight: 500;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            color: white;
            text-decoration: none;
        }

        .guardar {
            background-color: #4CAF50;
        }

        .guardar:hover {
            background-color: #43a047;
        }

        .volver {
            background-color: #f44336;
        }

        .volver:hover {
            background-color: #e53935;
        }

        .mensaje {
            margin-top: 20px;
            padding: 12px 15px;
            background-color: #e0f8e9;
            border-left: 6px solid #4CAF50;
            color: #2d662d;
            border-radius: 8px;
            font-weight: 500;
        }

        @media (max-width: 500px) {
            .boton {
                flex: 1 1 100%;
            }
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Registrar Consulta</h2>

    <form method="POST">
        <label>ID de la Cita:</label>
        <input type="number" name="id_cita" required placeholder="Ingrese el ID de la cita">

        <label>ID del Paciente:</label>
        <input type="number" name="id_paciente" required placeholder="Ingrese el ID del paciente">

        <label>ID del Médico:</label>
        <input type="number" name="id_medico" required placeholder="Ingrese el ID del médico">

        <label>Fecha:</label>
        <input type="date" name="fecha" required>

        <label>Motivo de la Consulta:</label>
        <textarea name="motivo_consulta" rows="2" placeholder="Motivo de la consulta"></textarea>

        <label>Signos Vitales:</label>
        <textarea name="signos_vitales" rows="2" placeholder="Ej: TA 120/80, FC 75"></textarea>

        <label>Examen Físico:</label>
        <textarea name="examen_fisico" rows="2" placeholder="Resultados del examen físico"></textarea>

        <label>Diagnóstico:</label>
        <textarea name="diagnostico" rows="2" placeholder="Diagnóstico del paciente"></textarea>

        <label>Tratamiento:</label>
        <textarea name="tratamiento" rows="2" placeholder="Tratamiento indicado"></textarea>

        <label>Receta:</label>
        <textarea name="receta" rows="2" placeholder="Medicamentos prescritos"></textarea>

        <label>Recomendaciones:</label>
        <textarea name="recomendaciones" rows="2" placeholder="Recomendaciones al paciente"></textarea>

        <div class="button-group">
            <button type="submit" name="guardar" class="boton guardar">Guardar</button>
            <a href="index.php" class="boton volver">Volver</a>
        </div>
    </form>

    <?php if($mensaje != "") { echo "<div class='mensaje'>$mensaje</div>"; } ?>
</div>

</body>
</html>