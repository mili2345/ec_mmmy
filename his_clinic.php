<?php
include("conexion.php");

$mensaje = "";

// Guardar historial clínico
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guardar'])) {
    $id_paciente = $_POST['id_paciente'];
    $grupo_sanguineo = strtoupper(trim($_POST['grupo_sanguineo']));
    $alergias = strtoupper(trim($_POST['alergias']));
    $enfermedades_cronicas = strtoupper(trim($_POST['enfermedades_cronicas']));
    $cirugias = strtoupper(trim($_POST['cirugias']));
    $antecedentes_familiares = strtoupper(trim($_POST['antecedentes_familiares']));
    $medicamentos_actuales = strtoupper(trim($_POST['medicamentos_actuales']));
    $notas = strtoupper(trim($_POST['notas']));

    $sql = "INSERT INTO historial_clinico 
            (id_pacientes, grupo_sanguineo, alergias, enfermedades_cronicas, cirugías, antecedentes_familiares, medicamentos_actuales, notas)
            VALUES ('$id_paciente', '$grupo_sanguineo', '$alergias', '$enfermedades_cronicas', '$cirugias', '$antecedentes_familiares', '$medicamentos_actuales', '$notas')";
    
    if (mysqli_query($conexion, $sql)) {
        $mensaje = "Historial clínico guardado correctamente.";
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
    <title>Registrar Historial Clínico</title>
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
            background: #ffffff;
            padding: 35px 40px;
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 650px;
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
    <h2>Registrar Historial Clínico</h2>

    <form method="POST">
        <label>ID del Paciente:</label>
        <input type="number" name="id_paciente" required placeholder="Ingrese el ID del paciente">

        <label>Grupo Sanguíneo:</label>
        <input type="text" name="grupo_sanguineo" placeholder="Ej: A+, O-, B+">

        <label>Alergias:</label>
        <textarea name="alergias" rows="2" placeholder="Ej: Penicilina, Polvo"></textarea>

        <label>Enfermedades Crónicas:</label>
        <textarea name="enfermedades_cronicas" rows="2" placeholder="Ej: Diabetes, Hipertensión"></textarea>

        <label>Cirugías:</label>
        <textarea name="cirugias" rows="2" placeholder="Ej: Apéndice 2018"></textarea>

        <label>Antecedentes Familiares:</label>
        <textarea name="antecedentes_familiares" rows="2" placeholder="Ej: Hipertensión, Cáncer"></textarea>

        <label>Medicamentos Actuales:</label>
        <textarea name="medicamentos_actuales" rows="2" placeholder="Ej: Metformina, Ibuprofeno"></textarea>

        <label>Notas:</label>
        <textarea name="notas" rows="2" placeholder="Notas adicionales"></textarea>

        <div class="button-group">
            <button type="submit" name="guardar" class="boton guardar">Guardar</button>
            <a href="index.php" class="boton volver">Volver</a>
        </div>
    </form>

    <?php if($mensaje != "") { echo "<div class='mensaje'>$mensaje</div>"; } ?>
</div>

</body>
</html>