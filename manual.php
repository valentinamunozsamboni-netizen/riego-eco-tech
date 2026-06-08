<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manual de Uso | Riego Eco Tech</title>

<style>

body{
{l}
    margin:0;
    font-family:Arial, Helvetica, sans-serif;

    background:
    linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)),
    url("img/inicioseccion.jpeg") no-repeat center center/cover;

    min-height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

    padding:40px;
}

/* CONTENEDOR */

.manual-box{

    width:95%;
    max-width:1200px;

    background:white;

    border-radius:30px;

    padding:30px;

    box-shadow:0 10px 30px rgba(0,0,0,0.3);

    text-align:center;
}

/* TITULO */

.manual-box h1{

    color:#0a2b5f;

    font-size:50px;

    margin-bottom:15px;
}

.manual-box p{

    color:#444;

    font-size:20px;

    margin-bottom:30px;
}

/* PDF */

.pdf{

    width:100%;

    height:700px;

    border:none;

    border-radius:20px;

    box-shadow:0 5px 20px rgba(0,0,0,0.2);
}

/* BOTON */

.boton{

    display:inline-block;

    margin-top:25px;

    background:#0a2b5f;

    color:white;

    text-decoration:none;

    padding:15px 35px;

    border-radius:15px;

    font-size:20px;

    transition:0.3s;
}

.boton:hover{

    background:#0984e3;

    transform:scale(1.05);
}

</style>

</head>

<body>

<div class="manual-box">

    <h1>📘 Manual de Uso</h1>

    <p>
        Aquí podrás visualizar el manual completo de funcionamiento de Riego Eco Tech.
    </p>

    <iframe 
        class="pdf"
        src="manual/manual usuario.pdf">
    </iframe>

    <br>

    <a href="manual/manual usuario.pdf" download class="boton">
        Descargar Manual
    </a>

</div>

</body>
</html>