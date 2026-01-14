<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = trim($_POST['correo_eliminar']);

    $sql = "DELETE FROM medicos WHERE correo='$correo'";

    if ($conexion->query($sql)) {
        echo "<script>
                alert('Médico eliminado correctamente');
                window.location='medicos.php';
              </script>";
    } else {
        echo "<script>
                alert('Error al eliminar médico');
                window.location='medicos.php';
              </script>";
    }
}
?>