<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Recuperar contraseña</title>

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
    background: rgba(255,255,255,0.92);
    padding: 40px;
    border-radius: 20px;
    width: 350px;
    text-align: center;
    box-shadow: 0px 10px 30px rgba(0,0,0,0.3);
}

h1 {
    color: #0a2b5f;
    font-size: 24px;
}

p {
    font-size: 14px;
    color: #333;
    margin-bottom: 20px;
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

a {
    display: block;
    margin-top: 15px;
    text-decoration: none;
    color: #0a2b5f;
    font-weight: bold;
}
</style>
</head>

<body>

<div class="container">

<h1>Recuperar contraseña</h1>

<p>Ingresa el correo con el que te registraste y te enviaremos un enlace para recuperar tu contraseña.</p>

<form method="POST" action="enviar_recuperacion.php">

<input type="email" name="correo" placeholder="Tu correo electrónico" required>

<button type="submit">Enviar enlace</button>

</form>

<a href="login.php">Volver al login</a>

</div>

</body>
</html>