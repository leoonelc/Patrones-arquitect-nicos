<?php
session_start();
if($_POST){
    $u=$_POST['usuario']; 
    $c=$_POST['clave'];
    if($u=='admin' && $c=='1234'){
        $_SESSION['usuario']='admin';
        header('Location: index.php');
        exit();
    } else { $error='Credenciales incorrectas'; }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login - Sistema de Evaluaciones</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>

/* Fondo blanco y negro */
body{
    background:#000000;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    position:relative;
    overflow:hidden;
}

/* Figuras decorativas */
.shape{
    position:absolute;
    border-radius:50%;
    background:rgba(255,255,255,0.08);
}

.s1{ width:220px;height:220px;top:-60px;left:-60px; }
.s2{ width:180px;height:180px;bottom:-50px;right:-40px; }
.s3{ width:110px;height:110px;bottom:25%;left:8%; }

/* Tarjeta */
.card-login{
    width:380px;
    border-radius:14px;
    background:#ffffff;
    border-top:4px solid #000;
}

/* Icono educativo */
.icon-edu{
    width:65px;
    height:65px;
    border-radius:50%;
    background:rgba(0,0,0,0.08);
    display:flex;
    align-items:center;
    justify-content:center;
    margin:0 auto 10px auto;
    font-size:32px;
    color:#000;
}

/* Texto */
.subtitulo{
    font-size:0.9rem;
    color:#444;
}

/* Badges educativos */
.badges-edu span{
    font-size:0.7rem;
    border-radius:50px;
    border:1px solid #000;
    padding:3px 8px;
    margin:2px;
}

</style>
</head>
<body>

<!-- FIGURAS -->
<div class="shape s1"></div>
<div class="shape s2"></div>
<div class="shape s3"></div>

<!-- TARJETA DE LOGIN -->
<div class="card shadow card-login p-4 position-relative">

    <div class="icon-edu">
        <i class="bi bi-mortarboard-fill"></i>
    </div>

    <h4 class="text-center mb-1" style="color:#000;">Sistema de Evaluaciones</h4>
    <p class="text-center mb-3 subtitulo">Accede para gestionar estudiantes, evaluaciones y resultados.</p>

    <form method="POST">
        <input class="form-control mb-2" name="usuario" placeholder="Usuario" required>
        <input class="form-control mb-3" name="clave" type="password" placeholder="Clave" required>

        <button class="btn btn-dark w-100" style="background:black;border-color:black;">
            Ingresar
        </button>
    </form>

    <div class="mt-3 text-center badges-edu">
        <span><i class="bi bi-people-fill"></i> Estudiantes</span>
        <span><i class="bi bi-journal-bookmark-fill"></i> Evaluaciones</span>
        <span><i class="bi bi-clipboard2-check-fill"></i> Resultados</span>
    </div>

</div>

<?php if(isset($error)): ?>
<script>
Swal.fire('Error','<?= $error ?>','error');
</script>
<?php endif; ?>

</body>
</html>
