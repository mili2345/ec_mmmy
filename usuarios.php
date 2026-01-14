<?php
include("conexion.php");

$mensaje = "";

// Guardar usuario
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guardar'])) {
    $id_usuario = $_POST['id_usuario'];
    $nombre_usuario = strtoupper(trim($_POST['nombre_usuario']));
    $nombre_completo = strtoupper(trim($_POST['nombre_completo']));
    $correo = strtolower(trim($_POST['correo']));
    $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT); // hash seguro
    $id_rol = $_POST['id_rol'];
    $activo = $_POST['activo'];

    $sql = "INSERT INTO usuarios 
            (id_usuario, nombre_usuario, nombre_completo, correo, password_hash, id_rol, activo)
            VALUES ('$id_usuario', '$nombre_usuario', '$nombre_completo', '$correo', '$password_hash', '$id_rol', '$activo')";

    if (mysqli_query($conexion, $sql)) {
        $mensaje = "Usuario registrado correctamente.";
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
    <title>Registrar Usuario</title>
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
    <h2>Registrar Usuario</h2>

    <form method="POST">
        <label>ID del Usuario:</label>
        <input type="number" name="id_usuario" required placeholder="Ingrese el ID del usuario">

        <label>Nombre de Usuario:</label>
        <input type="text" name="nombre_usuario" required placeholder="Ej: usuario123">

        <label>Nombre Completo:</label>
        <input type="text" name="nombre_completo" required placeholder="Ej: Juan Pérez">

        <label>Correo Electrónico:</label>
        <input type="email" name="correo" required placeholder="ejemplo@correo.com">

        <label>Contraseña:</label>
        <input type="password" name="password" required placeholder="Ingrese una contraseña segura">

        <label>Rol:</label>
        <input type="number" name="id_rol" required placeholder="Ingrese el ID del rol">

        <label>Activo:</label>
        <select name="activo" required>
            <option value="">Seleccione...</option>
            <option value="1">Sí</option>
            <option value="0">No</option>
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