<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $grupo_sanguineo = strtoupper(trim($_POST['grupo_sanguineo_eliminar']));

    $sql = "DELETE FROM historial clinico WHERE grupo_sanguineo='$grupo_sanguineo'";

    if ($conexion->query($sql)) {
        echo "<script>
                alert('Historial clinico eliminado correctamente');
                window.location='his_clinic.php';
              </script>";
    } else {
        echo "<script>
                alert('Error al eliminar historial clinico');
                window.location='his_clinic.php';
              </script>";
    }
}
?>