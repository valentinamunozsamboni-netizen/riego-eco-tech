<?php

$conexion = new mysqli("localhost", "root", "", "riego_eco_tech");

if($conexion->connect_error){
    die("Error de conexión");
}

if(isset($_POST['modificar'])){

    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $password = $_POST['password'];
    $cantidad_cultivos = $_POST['cantidad_cultivos'];

    // GUARDAR CULTIVOS
    $cultivos = "";

    if(isset($_POST['cultivos'])){

        $cultivos = implode(",", $_POST['cultivos']);

    }

    $sql = "UPDATE usuarios
            SET nombre='$nombre',
                correo='$correo',
                password='$password',
                cantidad_cultivos='$cantidad_cultivos',
                cultivos='$cultivos'
            WHERE id='$id'";

    if($conexion->query($sql)){
        echo "<script>alert('✅ Usuario modificado correctamente');</script>";
    }else{
        echo "<script>alert('❌ Error al modificar usuario');</script>";
    }
}

if(isset($_POST['eliminar'])){

    $id = $_POST['id'];

    $sql = "DELETE FROM usuarios WHERE id='$id'";

    if($conexion->query($sql)){
        echo "<script>alert('✅ Usuario eliminado correctamente');</script>";
    }else{
        echo "<script>alert('❌ Error al eliminar usuario');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Usuario</title>

<style>

body{
    font-family:Arial;
    background:#eef7ee;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

.container{
    background:white;
    padding:30px;
    border-radius:20px;
    width:400px;
    box-shadow:0 0 15px rgba(0,0,0,0.2);
}

h2{
    text-align:center;
    color:#198754;
    margin-bottom:20px;
}

input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border-radius:10px;
    border:1px solid #ccc;
    box-sizing:border-box;
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    margin-top:10px;
    color:white;
    font-weight:bold;
    cursor:pointer;
    font-size:15px;
}

.modificar{
    background:#198754;
}

.modificar:hover{
    background:#157347;
}

.eliminar{
    background:#dc3545;
}

.eliminar:hover{
    background:#bb2d3b;
}

#contenedorCultivos{
    margin-top:10px;
}

</style>

<script>

function crearCultivos(){

    let cantidad =
    document.getElementById("cantidad_cultivos").value;

    let contenedor =
    document.getElementById("contenedorCultivos");

    contenedor.innerHTML = "";

    for(let i = 1; i <= cantidad; i++){

        contenedor.innerHTML += `
        <input
        type="text"
        name="cultivos[]"
        placeholder="Nombre del cultivo ${i}">
        `;

    }

}

</script>

</head>
<body>

<div class="container">

<h2>Modificar o Eliminar Usuario</h2>

<form method="POST">

    <input
    type="number"
    name="id"
    placeholder="ID del usuario"
    required>

    <input
    type="text"
    name="nombre"
    placeholder="Nuevo nombre">

    <input
    type="email"
    name="correo"
    placeholder="Nuevo correo">

    <input
    type="password"
    name="password"
    placeholder="Nueva contraseña">

    <input
    type="number"
    id="cantidad_cultivos"
    name="cantidad_cultivos"
    placeholder="Nueva cantidad de cultivos"
    oninput="crearCultivos()">

    <div id="contenedorCultivos"></div>

    <button
    type="submit"
    name="modificar"
    class="modificar">

        MODIFICAR DATOS

    </button>

    <button
    type="submit"
    name="eliminar"
    class="eliminar">

        ELIMINAR USUARIO

    </button>

</form>

</div>

</body>
</html>