<?php

session_start();

include "config/db.php";

$usuario_id = $_SESSION['usuario_id'];

// ======================
// OBTENER DATOS DEL USUARIO
// ======================

$sql = "SELECT nombre, cultivos FROM usuarios WHERE id = $usuario_id";

$resultado = $conn->query($sql);

$usuario = $resultado->fetch_assoc();

$nombre_usuario = $usuario['nombre'];

$cultivos = explode(",", $usuario['cultivos']);

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Seleccionar Cultivo</title>

<style>

body{

    margin:0;
    font-family:Arial;

    /* IMAGEN DE FONDO */

    background:
    linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)),
    url("img/sistemas-de-riego.jpg") no-repeat center center/cover;

    min-height:100vh;

    display:flex;

    justify-content:center;

    align-items:center;

    flex-direction:column;

    text-align:center;
}

/* ======================
BIENVENIDA
====================== */

.bienvenida{

    position:fixed;

    top:20px;

    right:20px;

    background:white;

    padding:20px;

    width:320px;

    border-radius:18px;

    box-shadow:0px 0px 15px rgba(0,0,0,0.3);

    z-index:999;
}

.bienvenida h2{

    margin:0;

    color:#1d7c3d;

    font-size:24px;
}

.bienvenida p{

    margin-top:10px;

    font-size:17px;

    color:#333;
}

.id-box{

    margin-top:15px;

    background:#e9f7ef;

    padding:12px;

    border-radius:12px;

    text-align:center;

    font-size:20px;

    font-weight:bold;

    color:#198754;
}

/* ======================
TÍTULO
====================== */

h1{

    font-size:55px;

    color:white;

    text-shadow:0 5px 15px rgba(0,0,0,0.5);

    margin-bottom:50px;
}

/* ======================
CONTENEDOR
====================== */

.contenedor{

    display:flex;

    justify-content:center;

    align-items:center;

    gap:30px;

    flex-wrap:wrap;

    max-width:1000px;
}

/* ======================
BOTONES CULTIVOS
====================== */

.cultivo{

    background:#0a2b5f;

    color:white;

    padding:25px 40px;

    border-radius:20px;

    text-decoration:none;

    font-size:24px;

    font-weight:bold;

    transition:0.3s;

    box-shadow:0 10px 25px rgba(0,0,0,0.3);
}

.cultivo:hover{

    background:#0984e3;

    transform:scale(1.05);
}

</style>

</head>

<body>

<!-- ======================
BIENVENIDA
====================== -->

<div class="bienvenida">

    <h2>
        👋 Hola <?php echo $nombre_usuario; ?>
    </h2>

    <p>
        Bienvenido nuevamente.
    </p>

    <div class="id-box">

        ID: <?php echo $usuario_id; ?>

    </div>

</div>

<!-- ======================
TÍTULO
====================== -->

<h1>Selecciona tu cultivo</h1>

<!-- ======================
CULTIVOS
====================== -->

<div class="contenedor">

<?php

foreach($cultivos as $cultivo){

    $cultivo = trim($cultivo);

    echo "
    <a class='cultivo' href='dashboard.php?cultivo=$cultivo'>
        $cultivo
    </a>
    ";
}

?>

</div>

<br><br>

<a href="gestionar_cultivos.php" class="cultivo">
    🌱 Administrar Cultivos
</a>

</body>
</html>