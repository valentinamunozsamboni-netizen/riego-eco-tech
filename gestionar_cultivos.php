<?php

session_start();

include "config/db.php";

$usuario_id = $_SESSION['usuario_id'];

// OBTENER CULTIVOS ACTUALES

$sql = "SELECT cultivos FROM usuarios WHERE id='$usuario_id'";

$resultado = $conn->query($sql);

$usuario = $resultado->fetch_assoc();

$cultivos = [];

if(!empty($usuario['cultivos'])){
    $cultivos = explode(",", $usuario['cultivos']);
}

// AGREGAR CULTIVO

if(isset($_POST['agregar'])){

    $nuevo = trim($_POST['nuevo_cultivo']);

    if($nuevo != ""){

        $cultivos[] = $nuevo;

        $cultivosTexto = implode(",", $cultivos);

        $conn->query("
        UPDATE usuarios
        SET cultivos='$cultivosTexto',
        cantidad_cultivos='".count($cultivos)."'
        WHERE id='$usuario_id'
        ");

        header("Location: gestionar_cultivos.php");
        exit();
    }
}

// ELIMINAR CULTIVO

if(isset($_GET['eliminar'])){

    $indice = $_GET['eliminar'];

    unset($cultivos[$indice]);

    $cultivos = array_values($cultivos);

    $cultivosTexto = implode(",", $cultivos);

    $conn->query("
    UPDATE usuarios
    SET cultivos='$cultivosTexto',
    cantidad_cultivos='".count($cultivos)."'
    WHERE id='$usuario_id'
    ");

    header("Location: gestionar_cultivos.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestionar Cultivos</title>

<style>

body{

    font-family:Arial;

    background:#eef7ee;

    padding:40px;
}

.container{

    max-width:700px;

    margin:auto;

    background:white;

    padding:30px;

    border-radius:20px;

    box-shadow:0 0 15px rgba(0,0,0,0.2);
}

h1{

    text-align:center;

    color:#198754;
}

.cultivo{

    display:flex;

    justify-content:space-between;

    align-items:center;

    padding:15px;

    margin-top:10px;

    background:#f5f5f5;

    border-radius:12px;
}

.eliminar{

    background:#dc3545;

    color:white;

    text-decoration:none;

    padding:8px 15px;

    border-radius:8px;
}

input{

    width:100%;

    padding:12px;

    margin-top:20px;

    border-radius:10px;

    border:1px solid #ccc;
}

button{

    width:100%;

    padding:12px;

    margin-top:15px;

    border:none;

    border-radius:10px;

    background:#198754;

    color:white;

    font-weight:bold;

    cursor:pointer;
}

.volver{

    display:block;

    text-align:center;

    margin-top:25px;

    text-decoration:none;

    color:#0a2b5f;

    font-weight:bold;
}

</style>

</head>

<body>

<div class="container">

<h1> Gestionar Cultivos</h1>

<?php

foreach($cultivos as $i => $cultivo){

    echo "

    <div class='cultivo'>

        <span>$cultivo</span>

        <a class='eliminar'
        href='gestionar_cultivos.php?eliminar=$i'>

        ❌ Eliminar

        </a>

    </div>

    ";
}

?>

<form method="POST">

    <input
    type="text"
    name="nuevo_cultivo"
    placeholder="Nuevo cultivo">

    <button
    type="submit"
    name="agregar">

        Agregar Cultivo

    </button>

</form>

<a href="elegir_cultivo.php" class="volver">

⬅ Volver

</a>

</div>

</body>
</html>