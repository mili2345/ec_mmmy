<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tipo = trim($_POST['tipo_eliminar']);

    $sql = "DELETE FROM metodos WHERE correo='$tipo'";

    if ($conexion->query($sql)) {
        echo "<script>
                alert('Metodos eliminado correctamente');
                window.location='metodos.php';
              </script>";
    } else {
        echo "<script>
                alert('Error al eliminar médico');
                window.location='metodos.php';
              </script>";
    }
}
?>
