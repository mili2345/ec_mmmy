<?php
session_start();
if(!isset($_SESSION['usuario'])){
    header("Location: panel.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panel - Medical Care</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#f4fbff;}
header{width:100%;background:#0099dd;padding:18px 35px;color:white;display:flex;justify-content:space-between;align-items:center;position:sticky;top:0;z-index:100;}
header h1{font-size:25px;font-weight:700;}
nav a{margin-left:25px;text-decoration:none;color:white;font-weight:500;font-size:16px;}
.container{padding:40px 30px;}
.title{font-size:28px;font-weight:700;color:#005f87;margin-bottom:20px;}
.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:25px;margin-bottom:40px;}
.card{background:white;padding:25px;border-radius:20px;box-shadow:0 6px 18px rgba(0,0,0,0.1);text-align:center;transition:.3s;}
.card:hover{transform:translateY(-5px);box-shadow:0 10px 25px rgba(0,0,0,0.15);}
.card img{width:70px;margin-bottom:15px;}
.card h3{font-size:20px;color:#0077aa;margin-bottom:10px;}
.card p{color:#444;font-size:14px;}
</style>
</head>
<body>

<header>
<h1>MedicalCare</h1>
<nav>
<a href="logout.php">Cerrar sesión</a>
</nav>
</header>

<div class="container">
<h2 class="title">Bienvenido al sistema médico</h2>

<div class="cards">

    <a href="pacientes.php" style="text-decoration:none;color:inherit;">
        <div class="card">
            <img src="https://cdn-icons-png.flaticon.com/512/2966/2966327.png">
            <h3>Pacientes</h3>
            <p>Consulta, registra y administra información de pacientes.</p>
        </div>
    </a>

    <a href="medicos.php" style="text-decoration:none;color:inherit;">
        <div class="card">
            <img src="medicos.jpeg">
            <h3>Médicos</h3>
            <p>Revisa y gestiona todas las consultas médicas registradas.</p>
        </div>
    </a>

    <a href="metodos.php" style="text-decoration:none;color:inherit;">
        <div class="card">
            <img src="METODOS.jpeg">
            <h3>Métodos Anticonceptivos</h3>
            <p>Revisa y gestiona todas las consultas médicas registradas.</p>
        </div>
    </a>

    <a href="hist_andro.php" style="text-decoration:none;color:inherit;">
        <div class="card">
            <img src="hist_andro.jpeg">
            <h3>Historial Andrológico</h3>
            <p>Revisa y gestiona los historiales andrológicos.</p>
        </div>
    </a>

    <a href="hist_gineco.php" style="text-decoration:none;color:inherit;">
        <div class="card">
            <img src="hist_gineco.jpeg">
            <h3>Historial Ginecológico</h3>
            <p>Revisa y gestiona los historiales ginecológicos.</p>
        </div>
    </a>

    <a href="v_estudios.php" style="text-decoration:none;color:inherit;">
        <div class="card">
            <img src="v_Estudios.png">
            <h3>Vacunas y Estudios</h3>
            <p>Revisa y gestiona todas las vacunas con sus estudios.</p>
        </div>
    </a>

    <a href="consultas.php" style="text-decoration:none;color:inherit;">
        <div class="card">
            <img src="https://cdn-icons-png.flaticon.com/512/2966/2966480.png">
            <h3>Consultas</h3>
            <p>Revisa y gestiona todas las consultas médicas registradas.</p>
        </div>
    </a>

    <a href="docum_pacientes.php" style="text-decoration:none;color:inherit;">
        <div class="card">
            <img src="https://cdn-icons-png.flaticon.com/512/2966/2966395.png">
            <h3>Documentos Pacientes</h3>
            <p>Accede a resultados y estudios clínicos de pacientes.</p>
        </div>
    </a>

    <a href="citas.php" style="text-decoration:none;color:inherit;">
        <div class="card">
            <img src="https://cdn-icons-png.flaticon.com/512/3087/3087467.png">
            <h3>Citas</h3>
            <p>Control de vacunas aplicadas y faltantes.</p>
        </div>
    </a>

    <a href="his_clinic.php" style="text-decoration:none;color:inherit;">
        <div class="card">
            <img src="https://cdn-icons-png.flaticon.com/512/439/439216.png">
            <h3>Historial Clínico</h3>
            <p>Historial andrológico, ginecológico y general.</p>
        </div>
    </a>

    <a href="auditoria.html" style="text-decoration:none;color:inherit;">
        <div class="card">
            <img src="audi.png">
            <h3>Auditoría</h3>
            <p>Control de la auditoría.</p>
        </div>
    </a>

    <a href="servicios.html" style="text-decoration:none;color:inherit;">
        <div class="card">
            <img src="https://cdn-icons-png.flaticon.com/512/2966/2966383.png">
            <h3>Servicios</h3>
            <p>Listado de servicios médicos disponibles.</p>
        </div>
    </a>

    <a href="videos.html" style="text-decoration:none;color:inherit;">
        <div class="card">
            <img src="https://cdn-icons-png.flaticon.com/512/2966/2966501.png">
            <h3>Videos y Pláticas</h3>
            <p>Material visual para apoyo médico y educativo.</p>
        </div>
    </a>

    <a href="login.php" style="text-decoration:none;color:inherit;">
        <div class="card">
            <img src="https://cdn-icons-png.flaticon.com/512/1828/1828961.png">
            <h3>Salir</h3>
            <p>Cerrar sesión</p>
        </div>
    </a>

</div>
</div>

</body>
</html>