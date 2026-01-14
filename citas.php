<?php
include("conexion.php");

$mensaje = "";

// Guardar cita
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guardar'])) {
    $id_paciente = $_POST['id_paciente'];
    $id_medico = $_POST['id_medico'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];
    $motivo = strtoupper(trim($_POST['motivo']));
    $estado = strtoupper(trim($_POST['estado']));
    $recordatorio_por = strtoupper(trim($_POST['recordatorio_por']));

    $sql = "INSERT INTO citas 
            (id_pacientes, id_medicos, fecha, hora, motivo, estado, recordatorio_por)
            VALUES ('$id_paciente', '$id_medico', '$fecha', '$hora', '$motivo', '$estado', '$recordatorio_por')";
    
    if (mysqli_query($conexion, $sql)) {
        $mensaje = "Cita registrada correctamente.";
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
    <title>Registrar Cita</title>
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

        input, select, textarea {
            width: 100%;
            padding: 12px 15px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: #f9f9f9;
        }

        input:focus, select:focus, textarea:focus {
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
    <h2>Registrar Cita</h2>

    <form method="POST">
        <label>ID del Paciente:</label>
        <input type="number" name="id_paciente" required placeholder="Ingrese el ID del paciente">

        <label>ID del Médico:</label>
        <input type="number" name="id_medico" required placeholder="Ingrese el ID del médico">

        <label>Fecha:</label>
        <input type="date" name="fecha" required>

        <label>Hora:</label>
        <input type="time" name="hora" required>

        <label>Motivo:</label>
        <textarea name="motivo" rows="2" placeholder="Motivo de la cita"></textarea>

        <label>Estado:</label>
        <select name="estado" required>
            <option value="">Seleccione...</option>
            <option value="PENDIENTE">Pendiente</option>
            <option value="CONFIRMADA">Confirmada</option>
            <option value="CANCELADA">Cancelada</option>
        </select>

        <label>Recordatorio por:</label>
        <select name="recordatorio_por" required>
            <option value="">Seleccione...</option>
            <option value="CORREO">Correo</option>
            <option value="SMS">SMS</option>
            <option value="LLAMADA">Llamada</option>
        </select>

        <div class="button-group">
            <button type="submit" name="guardar" class="boton guardar">Guardar</button>
            <a href="index.php" class="boton volver">Volver</a>
        </div>
    </form>

    <?php if($mensaje != "") { echo "<div class='mensaje'>$mensaje</div>"; } ?>
</div>

</body>
</html>