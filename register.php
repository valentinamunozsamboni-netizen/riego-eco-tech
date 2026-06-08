<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include "config/db.php";

$mensaje = "";
$mostrarBienvenida = false;
$id_usuario = "";
$nombre_usuario = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST['nombre'];

    $correo = $_POST['correo'];

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $cantidad = intval($_POST['cantidad_cultivos']);

    // ======================
    // CULTIVOS
    // ======================

    $cultivos_array = [];

    if(isset($_POST['cultivos'])){

        foreach($_POST['cultivos'] as $cultivo){

            $cultivo = trim($cultivo);

            if($cultivo != ""){

                $cultivos_array[] = $cultivo;
            }
        }
    }

    // convertir array a texto
    $cultivos = implode(",", $cultivos_array);

    // ======================
    // VERIFICAR CORREO
    // ======================

    $verificar = $conn->prepare("SELECT id FROM usuarios WHERE correo = ?");

    $verificar->bind_param("s", $correo);

    $verificar->execute();

    $resultado = $verificar->get_result();

    if ($resultado->num_rows > 0) {

        $mensaje = "❌ Este correo ya está en uso";

    } else {

        $sql = $conn->prepare("INSERT INTO usuarios
        (nombre, correo, password, cantidad_cultivos, cultivos)

        VALUES (?, ?, ?, ?, ?)");

        $sql->bind_param(
            "sssis",
            $nombre,
            $correo,
            $password,
            $cantidad,
            $cultivos
        );

        if ($sql->execute()) {

            // ======================
            // OBTENER ID
            // ======================

            $id_usuario = $sql->insert_id;

            $_SESSION['usuario_id'] = $id_usuario;

            // ======================
            // MOSTRAR BIENVENIDA
            // ======================

            $mostrarBienvenida = true;

            $nombre_usuario = $nombre;

        } else {

            $mensaje = "❌ Error al registrar";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro</title>

<style>

body{
    margin:0;
    font-family: Arial;

    background-image: url('img/registro.jpeg');
    background-size: cover;
    background-position: center;

    height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;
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

    animation: aparecer 0.5s ease;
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

@keyframes aparecer{

    from{
        opacity:0;
        transform:translateY(-20px);
    }

    to{
        opacity:1;
        transform:translateY(0px);
    }
}

/* ======================
FORMULARIO
====================== */

.formulario{

    background: rgba(255,255,255,0.92);

    width:380px;

    padding:40px;

    border-radius:20px;

    box-shadow:0px 0px 15px rgba(0,0,0,0.3);
}

h1{
    text-align:center;
    color:#1d7c3d;
    margin-bottom:20px;
}

input{

    width:100%;

    padding:12px;

    margin-top:12px;

    border-radius:8px;

    border:1px solid #ccc;

    box-sizing:border-box;
}

button{

    width:100%;

    padding:12px;

    margin-top:20px;

    border:none;

    border-radius:8px;

    background:#28a745;

    color:white;

    font-size:16px;

    cursor:pointer;
}

button:hover{
    background:#1f8a38;
}

.link{

    text-align:center;

    margin-top:15px;
}

.link a{

    text-decoration:none;

    color:#0a2b5f;

    font-weight:bold;
}

.mensaje{

    margin-top:15px;

    text-align:center;

    font-weight:bold;
}

</style>

<script>

// ======================
// CREAR INPUTS DINÁMICOS
// ======================

function crearInputs(){

    let cantidad = document.getElementById("cantidad").value;

    let contenedor = document.getElementById("contenedorCultivos");

    contenedor.innerHTML = "";

    for(let i = 1; i <= cantidad; i++){

        contenedor.innerHTML += `

        <input type="text"
        name="cultivos[]"
        placeholder="Cultivo ${i}"
        required>

        `;
    }
}

// ======================
// REDIRECCIÓN AUTOMÁTICA
// ======================

setTimeout(() => {

    let bienvenida = document.getElementById("bienvenidaBox");

    if(bienvenida){

        window.location = "elegir_cultivo.php";
    }

}, 5000);

</script>

</head>

<body>

<?php if($mostrarBienvenida){ ?>

<div class="bienvenida" id="bienvenidaBox">

    <h2>
        👋 Hola <?php echo $nombre_usuario; ?>
    </h2>

    <p>
        Tu cuenta fue creada correctamente.
    </p>

    <div class="id-box">

        ID: <?php echo $id_usuario; ?>

    </div>

</div>

<?php } ?>

<div class="formulario">

<h1>Crear Cuenta</h1>

<form method="POST">

<input type="text"
name="nombre"
placeholder="Nombre completo"
required>

<input type="email"
name="correo"
placeholder="Correo electrónico"
required>

<input type="password"
name="password"
placeholder="Contraseña"
required>

<input type="number"
id="cantidad"
name="cantidad_cultivos"
placeholder="¿Cuántos cultivos tienes?"
required
oninput="crearInputs()">

<!-- CULTIVOS DINÁMICOS -->

<div id="contenedorCultivos"></div>

<button type="submit">

Registrarse

</button>

</form>

<div class="mensaje">

<?php echo $mensaje; ?>

</div>

<div class="link">

¿Ya tienes cuenta?

<br><br>

<a href="login.php">

Ir al inicio de sesión

</a>

</div>

</div>

</body>
</html>