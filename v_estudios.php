<?php
include("conexion.php");

$mensaje = "";

// Guardar vacuna o estudio
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guardar'])) {
    $id_paciente = $_POST['id_paciente'];
    $tipo = strtoupper(trim($_POST['tipo']));
    $descripcion = strtoupper(trim($_POST['descripcion']));
    $fecha = $_POST['fecha'];
    $resultado = strtoupper(trim($_POST['resultado']));
    $realizado_por = strtoupper(trim($_POST['realizado_por']));

    // Subir archivo
    $archivo_resuelto = "";
    if(isset($_FILES['archivo_resuelto']) && $_FILES['archivo_resuelto']['error'] == 0){
        $nombreArchivo = $_FILES['archivo_resuelto']['name'];
        $tmpArchivo = $_FILES['archivo_resuelto']['tmp_name'];
        $ruta = "archivos/" . $nombreArchivo;
        if(!is_dir("archivos")){
            mkdir("archivos", 0777, true);
        }
        if(move_uploaded_file($tmpArchivo, $ruta)){
            $archivo_resuelto = $ruta;
        }
    }

    $sql = "INSERT INTO vacunas_estudios 
            (id_pacientes, tipo, descripcion, fecha, resultado, realizado_por, archivo_resuelto)
            VALUES ('$id_paciente', '$tipo', '$descripcion', '$fecha', '$resultado', '$realizado_por', '$archivo_resuelto')";
    
    if (mysqli_query($conexion, $sql)) {
        $mensaje = "Vacuna/Estudio guardado correctamente.";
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
    <title>Vacunas y Estudios</title>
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
    <h2>Vacunas y Estudios</h2>

    <form method="POST" enctype="multipart/form-data">
        <label>ID del Paciente:</label>
        <input type="number" name="id_paciente" required placeholder="Ingrese el ID del paciente">

        <label>Tipo:</label>
        <input type="text" name="tipo" placeholder="Ej: Vacuna, Estudio de sangre">

        <label>Descripción:</label>
        <textarea name="descripcion" rows="2" placeholder="Descripción del estudio o vacuna"></textarea>

        <label>Fecha:</label>
        <input type="date" name="fecha">

        <label>Resultado:</label>
        <textarea name="resultado" rows="2" placeholder="Resultado del estudio o aplicación"></textarea>

        <label>Realizado por:</label>
        <input type="text" name="realizado_por" placeholder="Nombre del médico o laboratorio">

        <label>Archivo resuelto:</label>
        <input type="file" name="archivo_resuelto" accept=".pdf,.jpg,.png,.jpeg">

        <div class="button-group">
            <button type="submit" name="guardar" class="boton guardar">Guardar</button>
            <a href="index.php" class="boton volver">Volver</a>
        </div>
    </form>

    <?php if($mensaje != "") { echo "<div class='mensaje'>$mensaje</div>"; } ?>
</div>

</body>
</html>