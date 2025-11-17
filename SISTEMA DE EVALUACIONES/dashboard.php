<?php
require_once("config/conexion.php");
$c=new ClaseConectar();
$db=$c->ProcedimientoConectar();

$est=@mysqli_fetch_row(mysqli_query($db,"SELECT COUNT(*) FROM estudiantes"))[0] ?? 0;
$eva=@mysqli_fetch_row(mysqli_query($db,"SELECT COUNT(*) FROM evaluaciones"))[0] ?? 0;
$res=@mysqli_fetch_row(mysqli_query($db,"SELECT COUNT(*) FROM resultados"))[0] ?? 0;

$max = max($est, $eva, $res); 
?>
<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f8f9fa;
}

/* Contenedores */
.info-box{
    background:white;
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
}

/* Títulos */
.info-title{
    font-size:1.2rem;
    font-weight:600;
    margin-bottom:4px;
}

/* Descripción gris */
.info-desc{
    font-size:0.9rem;
    color:#555;
    margin-bottom:8px;
}

/* Contenedor barra */
.bar-container{
    background:#eaeaea;
    height:32px;
    border-radius:8px;
    position:relative;
    overflow:hidden;
}

/* Barra animada */
.bar{
    height:100%;
    line-height:32px;
    font-weight:600;
    padding-left:10px;
    color:#000;
    animation: grow 1.4s ease-out forwards;
}

/* Colores pastel */
.bar-blue{ background:#dceaff; }
.bar-green{ background:#defce3; }
.bar-pink{ background:#ffe4e9; }

/* Animación */
@keyframes grow{
    from{ width:0%; }
    to{ width:var(--value); }
}

</style>

</head>
<body class="p-4">

<h3 class="mb-1">Dashboard General</h3>
<p class="text-muted">Estado actual del sistema</p>

<!-- ESTUDIANTES -->
<div class="info-box">
    <div class="info-title">Estudiantes</div>
    <div class="info-desc">Estado actual de estudiantes registrados en la plataforma.</div>

    <div class="bar-container">
        <div class="bar bar-blue" style="--value:<?= ($est/$max)*100 ?>%;">
            <?= $est ?> estudiantes
        </div>
    </div>
</div>

<!-- EVALUACIONES -->
<div class="info-box">
    <div class="info-title">Evaluaciones</div>
    <div class="info-desc">Total de evaluaciones creadas y disponibles para los estudiantes.</div>

    <div class="bar-container">
        <div class="bar bar-green" style="--value:<?= ($eva/$max)*100 ?>%;">
            <?= $eva ?> evaluaciones
        </div>
    </div>
</div>

<!-- RESULTADOS -->
<div class="info-box">
    <div class="info-title">Resultados</div>
    <div class="info-desc">Notas registradas en el sistema y vinculadas a sus evaluaciones.</div>

    <div class="bar-container">
        <div class="bar bar-pink" style="--value:<?= ($res/$max)*100 ?>%;">
            <?= $res ?> resultados
        </div>
    </div>
</div>

</body>
</html>
