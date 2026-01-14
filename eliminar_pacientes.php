<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $curp = strtoupper(trim($_POST['curp_eliminar']));

    $sql = "DELETE FROM pacientes WHERE curp='$curp'";

    if ($conexion->query($sql)) {
        echo "<script>
                alert('Paciente eliminado correctamente');
                window.location='pacientes.php';
              </script>";
    } else {
        echo "<script>
                alert('Error al eliminar paciente');
                window.location='pacientes.php';
              </script>";
    }
}
?>