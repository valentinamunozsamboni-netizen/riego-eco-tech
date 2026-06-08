<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include "config/db.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $correo = trim($_POST["correo"]);
    $password = $_POST["password"];

    $sql = "SELECT * FROM usuarios WHERE correo='$correo'";
    $res = $conn->query($sql);

    if ($res->num_rows > 0) {
        $user = $res->fetch_assoc();

        if (password_verify($password, $user["password"])) {

            $_SESSION["usuario_id"] = $user["id"];
            $_SESSION["cultivos"] = $user["cultivos"];
            $_SESSION["nombres_cultivos"] = $user["nombres_cultivos"];

            header("Location: elegir_cultivo.php");
            exit();

        } else {
            $mensaje = "❌ Contraseña incorrecta";
        }
    } else {
        $mensaje = "❌ Usuario no encontrado";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login</title>

<style>
body {
    margin: 0;
    font-family: Arial;
    background: url("img/inicioseccion.jpeg") no-repeat center center/cover;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.container {
    background: rgba(255,255,255,0.9);
    padding: 40px;
    border-radius: 20px;
    width: 350px;
    text-align: center;
    box-shadow: 0px 10px 30px rgba(0,0,0,0.3);
}

h1 {
    color: #0a2b5f;
}

input {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 10px;
    border: 1px solid #ccc;
}

button {
    width: 100%;
    padding: 12px;
    background: #1fa67a;
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 16px;
    cursor: pointer;
}

button:hover {
    background: #188f68;
}

.error {
    color: red;
    margin-bottom: 10px;
}

a {
    display: block;
    margin-top: 12px;
    text-decoration: none;
    color: #0a2b5f;
    font-weight: bold;
}

a:hover {
    color: #1fa67a;
}

/* BOTON RECUPERAR */
.recuperar {
    margin-top: 10px;
    font-size: 14px;
    color: #1fa67a;
    font-weight: bold;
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
    text-transform: lowercase;
}


</style>
</head>

<body>

<div class="container">

<h1>Inicio de Sesión</h1>

<?php if ($mensaje != "") echo "<div class='error'>$mensaje</div>"; ?>

<form method="POST">

<input type="email" name="correo" placeholder="Correo electrónico" required>

<input type="password" name="password" placeholder="Contraseña" required>

<button type="submit">Entrar</button>

</form>

<a href="register.php">Crear cuenta</a>

<!-- ✅ BOTÓN NUEVO -->
<a class="recuperrar" href="recuperrar.php">
    ¿Olvidaste tu contraseña? Recuperarla
</a>
<a href="editar_usuario.php" class="btn">
        ELIMINAR USUARIO O MODIFICAR DATOS
        </a>

</div>

</body>
</html>