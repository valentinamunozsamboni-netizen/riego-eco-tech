<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Riego Eco Tech</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial, Helvetica, sans-serif;
    overflow-x:hidden;
    background:#eef7ee;
}

/* VIDEO PRINCIPAL */

.nav{
    position:relative;
    width:100%;
    height:100vh;
    overflow:hidden;
}

.nav video{
    position:absolute;
    width:100%;
    height:100%;
    object-fit:cover;
}

/* CAPA OSCURA */

.overlay{
    position:absolute;
    inset:0;
    background:rgba(0,0,0,0.45);

    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;

    text-align:center;

    z-index:2;

    color:white;
}

/* TITULOS */

.overlay h1{
    font-size:75px;
    margin-bottom:20px;
}

.overlay h1 span{
    color:#43d4b4;
}

.overlay h2{
    font-size:30px;
    margin-bottom:40px;
    font-weight:normal;
}

/* BOTONES */

.botones{
    display:flex;
    gap:25px;
}

.botones a{
    text-decoration:none;
    padding:16px 38px;
    border-radius:15px;
    font-size:20px;
    font-weight:bold;
    transition:0.3s;
}

.botones a:first-child{
    background:linear-gradient(135deg,#00b894,#0984e3);
    color:white;
}

.botones a:last-child{
    background:white;
    color:#00b894;
    border:2px solid #00b894;
}

.botones a:hover{
    transform:scale(1.05);
    background:#00cec9;
    color:white;
}

/* SECCION NAVS */

.fondo-imagen{

    position:relative;

    background:
    linear-gradient(rgba(5,25,55,0.82), rgba(5,25,55,0.82)),
    url("img/inicioseccion.jpeg") no-repeat center center/cover;

    padding:120px 40px 140px;

    margin-top:-80px;

    border-top-left-radius:120px;

    border-top-right-radius:120px;

    z-index:5;

    text-align:center;
}

/* TEXTO FONDO */

.texto-fondo{

    max-width:1100px;

    margin:auto;

    margin-bottom:90px;

    color:white;
}

.texto-fondo h2{

    font-size:65px;

    margin-bottom:35px;

    color:#43d4b4;

    text-shadow:0 5px 15px rgba(0,0,0,0.4);
}

.texto-fondo p{

    font-size:26px;

    line-height:1.9;
}

/* TARJETAS GIRATORIAS */

.cards{

    display:flex;

    justify-content:center;

    gap:45px;

    flex-wrap:wrap;
}

.card{

    width:370px;

    height:430px;

    perspective:1200px;
}

.card-inner{

    width:100%;

    height:100%;

    position:relative;

    transform-style:preserve-3d;

    transition:transform 0.8s;
}

.card:hover .card-inner{

    transform:rotateY(180deg);
}

.card-front,
.card-back{

    position:absolute;

    width:100%;

    height:100%;

    border-radius:35px;

    backface-visibility:hidden;

    display:flex;

    flex-direction:column;

    justify-content:center;

    align-items:center;

    text-align:center;

    padding:35px;

    color:white;

    box-shadow:0 15px 35px rgba(0,0,0,0.35);
}

.card-front{

    background:linear-gradient(135deg,#00b894,#0984e3);
}

.card-back{

    background:linear-gradient(135deg,#00cec9,#0984e3);

    transform:rotateY(180deg);

    font-size:23px;

    line-height:1.7;
}

/* ICONOS */

.icono{

    width:130px;

    height:130px;

    border-radius:50%;

    background:white;

    display:flex;

    justify-content:center;

    align-items:center;

    font-size:65px;

    margin-bottom:30px;

    box-shadow:0 10px 25px rgba(0,0,0,0.25);
}

.card-front h3{

    font-size:46px;

    margin-bottom:25px;
}

.card-front p{

    font-size:23px;

    line-height:1.6;
}

/* SECCIONES */

.seccion{
    padding:120px 8%;
    text-align:center;
}

.seccion h2{
    font-size:60px;
    color:#0a2b5f;
    margin-bottom:35px;
}

.seccion p{
    max-width:1100px;
    margin:auto;
    font-size:24px;
    line-height:1.8;
    color:#123;
}

/* QUIENES SOMOS */

.quienes{
    background:white;
}

/* PROBLEMATICA */

.problematica{

    background:
    linear-gradient(rgba(255,255,255,0.92), rgba(255,255,255,0.92)),
    url("img/inicioseccion.jpeg") center/cover;
}

.contador-box{
    margin-top:70px;
}

.contador{
    font-size:85px;
    color:#00b894;
    font-weight:bold;
}

.contador-texto{
    margin-top:20px;
    font-size:30px;
    color:#0a2b5f;
}

/* CONTACTO */

.contacto{
    background:#0a2b5f;
    color:white;
}

.contacto h2{
    color:white;
}

.contactos-box{
    display:flex;
    justify-content:center;
    gap:40px;
    flex-wrap:wrap;
    margin-top:60px;
}

.contact-card{
    background:white;
    color:#123;
    width:330px;
    padding:40px;
    border-radius:25px;
    box-shadow:0 10px 20px rgba(0,0,0,0.2);
}

.contact-card h3{
    font-size:34px;
    margin-bottom:20px;
    color:#0a2b5f;
}

.contact-card a{
    text-decoration:none;
    color:#0a2b5f;
    font-size:22px;
    font-weight:bold;
    transition:0.3s;
}

.contact-card a:hover{
    color:#0984e3;
}

/* COMENTARIOS */

.comentarios{
    background:#dfefff;
}

.form-comentario{
    max-width:850px;
    margin:60px auto 0;
    display:flex;
    flex-direction:column;
    gap:25px;
}

.form-comentario input,
.form-comentario textarea{
    width:100%;
    padding:22px;
    border:none;
    border-radius:18px;
    font-size:18px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.form-comentario textarea{
    min-height:200px;
    resize:none;
}

.form-comentario button{
    padding:18px;
    border:none;
    border-radius:15px;
    background:#0a2b5f;
    color:white;
    font-size:22px;
    cursor:pointer;
    transition:0.3s;
}

.form-comentario button:hover{
    transform:scale(1.03);
    background:#0984e3;
}
/* PEACH */

.peach{
    background:white;
    padding-top:80px;
    padding-bottom:80px;
}

.peach-contenido{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:60px;
    flex-wrap:wrap;
    max-width:1300px;
    margin:auto;
}

.peach-texto{
    flex:1;
    min-width:300px;
    text-align:left;
}

.peach-texto h2{
    font-size:55px;
    color:#0a2b5f;
    margin-bottom:25px;
}

.peach-texto p{
    font-size:24px;
    line-height:1.8;
    color:#123;
}

.peach-video{
    flex:1;
    min-width:320px;
    display:flex;
    justify-content:center;
}

.peach-video video{
    width:100%;
    max-width:520px;
    border-radius:30px;
    box-shadow:0 15px 35px rgba(0,0,0,0.25);
}

/* RESPONSIVE PEACH */

@media(max-width:900px){

    .peach-texto{
        text-align:center;
    }

    .peach-texto h2{
        font-size:40px;
    }

    .peach-texto p{
        font-size:20px;
    }
}

/* FOOTER */

.footer{
    background:#03142b;
    color:white;
    text-align:center;
    padding:30px;
    font-size:18px;
}

/* RESPONSIVE */

@media(max-width:1000px){

    .overlay h1{
        font-size:50px;
    }

    .overlay h2{
        font-size:24px;
    }

    .contador{
        font-size:60px;
    }

    .seccion h2{
        font-size:42px;
    }

    .seccion p{
        font-size:20px;
    }

    .texto-fondo h2{
        font-size:45px;
    }

    .texto-fondo p{
        font-size:22px;
    }
}

@media(max-width:600px){

    .overlay h1{
        font-size:38px;
    }

    .overlay h2{
        font-size:18px;
    }

    .botones{
        flex-direction:column;
    }

    .contador{
        font-size:42px;
    }

    .card{
        width:95%;
        height:400px;
    }

    .texto-fondo h2{
        font-size:35px;
    }

    .texto-fondo p{
        font-size:18px;
    }
}
/* BOTON MANUAL */

.btn-manual{

    position:fixed;

    top:20px;

    right:20px;

    background:#0a2b5f;

    color:white;

    text-decoration:none;

    padding:14px 24px;

    border-radius:15px;

    font-size:18px;

    font-weight:bold;

    z-index:999;

    box-shadow:0 5px 15px rgba(0,0,0,0.3);

    transition:0.3s;
}

.btn-manual:hover{

    background:#0984e3;

    transform:scale(1.05);
}

</style>
</head>

<body>

<!-- VIDEO PRINCIPAL -->
 <!-- BOTON MANUAL -->

<a href="manual.php" class="btn-manual">
    📘 Manual de Uso
</a>

<div class="nav">

    <video autoplay muted loop>
        <source src="plantita.mp4.mp4" type="video/mp4">
    </video>

    <div class="overlay">

        <h1>
            RIEGO
            <span>ECO TECH</span>
        </h1>

        <h2>
            El mejor sistema de riego inteligente
        </h2>

        <div class="botones">

        <a href="register.php" class="btn">REGISTRARSE</a>

         <a href="login.php" class="btn">INICIAR SESIÓN</a>

        </div>

    </div>

</div>

<!-- NAVS GIRATORIAS -->

<div class="fondo-imagen">

    <div class="texto-fondo">

        <h2>
            Innovación tecnológica para salvar millones de litros de agua
        </h2>

        <p>
            En Riego Eco Tech trabajamos para transformar la agricultura mediante sistemas inteligentes de riego automatizado. Nuestro propósito es reducir el desperdicio de agua, optimizar los cultivos y construir un futuro más sostenible usando tecnología moderna enfocada en el cuidado del medio ambiente y la eficiencia agrícola.
        </p>

    </div>

    <div class="cards">

        <div class="card">

            <div class="card-inner">

                <div class="card-front">

                    <div class="icono">🌱</div>

                    <h3>Misión</h3>

                    <p>
                        Conoce nuestro compromiso con el cuidado del agua.
                    </p>

                </div>

                <div class="card-back">

                    Buscamos reducir el desperdicio de agua y mejorar el cuidado de los cultivos usando tecnología innovadora.

                </div>

            </div>

        </div>

        <div class="card">

            <div class="card-inner">

                <div class="card-front">

                    <div class="icono">💧</div>

                    <h3>Visión</h3>

                    <p>
                        Crear soluciones inteligentes de riego automatizado.
                    </p>

                </div>

                <div class="card-back">

                    Para 2028 queremos posicionarnos como una empresa líder en soluciones tecnológicas agrícolas en Colombia.

                </div>

            </div>

        </div>

        <div class="card">

            <div class="card-inner">

                <div class="card-front">

                    <div class="icono">🌿</div>

                    <h3>Objetivo</h3>

                    <p>
                        Ser líderes en innovación agrícola y sostenibilidad.
                    </p>

                </div>

                <div class="card-back">

                    Nuestro objetivo es desarrollar sistemas de riego inteligentes que permitan optimizar el uso del agua y promover una agricultura más eficiente y sostenible.

                </div>

            </div>

        </div>

    </div>

</div>

<!-- QUIENES SOMOS -->

<section class="seccion quienes">

    <h2>¿Quiénes Somos?</h2>

    <p>
        En Riego Eco Tech somos una empresa enfocada en crear soluciones tecnológicas inteligentes para optimizar el uso del agua en la agricultura. Nuestro sistema utiliza sensores y automatización para reducir el desperdicio de agua, mejorar el rendimiento de los cultivos y ayudar al cuidado del medio ambiente mediante una agricultura más eficiente y sostenible.
    </p>

</section>
<!-- PEACH / CAMPAÑA -->

<section class="seccion peach">

    <div class="peach-contenido">

        <div class="peach-texto">

            <h2>Nuestro Peach</h2>

            <p>
                Esta es nuestra campaña de marketing para mostrar cómo
                Riego Eco Tech ayuda a optimizar el uso del agua mediante
                tecnología inteligente, automatización y sostenibilidad agrícola.
            </p>

        </div>

        <div class="peach-video">

            <video controls>
                <source src="video ingles.mp4" type="video/mp4">
            </video>

        </div>

    </div>

</section>

<!-- PROBLEMATICA -->

<section class="seccion problematica">

    <h2>Nuestra problemática principal</h2>

    <p>
        En Colombia se desperdician millones de litros de agua diariamente debido al uso ineficiente de sistemas de riego tradicionales. Muchas veces los cultivos reciben más agua de la necesaria por falta de monitoreo y automatización. Nuestro objetivo es disminuir este desperdicio utilizando tecnología inteligente que active el riego únicamente cuando el cultivo realmente lo necesite.
    </p>

    <div class="contador-box">

        <div class="contador" id="contadorAgua">
            8500000
        </div>

        <div class="contador-texto">
            Litros de agua desperdiciados diariamente
        </div>

    </div>

</section>

<!-- CONTACTO -->

<section class="seccion contacto">

    <h2>Contáctanos</h2>

    <div class="contactos-box">

        <div class="contact-card">

            <h3>WhatsApp</h3>

            <a href="https://wa.me/573025925562" target="_blank">
                +57 302 594 5562
            </a>

        </div>

        <div class="contact-card">

            <h3>Correo</h3>

            <a href="mailto:riegoecotech@gmail.com">
                riegoecotech@gmail.com
            </a>

        </div>

    </div>

</section>

<!-- COMENTARIOS -->

<section class="seccion comentarios">

    <h2>Déjanos tu comentario</h2>

    <p>
        Queremos conocer tu opinión y seguir mejorando nuestro sistema.
    </p>

   <form class="form-comentario" method="POST" action="guardar_comentario.php">

    <input
    type="text"
    name="nombre"
    placeholder="Tu nombre"
    required>

    <textarea
    name="comentario"
    placeholder="Escribe tu comentario..."
    required></textarea>

    <button type="submit">
        Enviar comentario
    </button>

</form>

</section>

<!-- FOOTER -->

<div class="footer">

    © 2026 Riego Eco Tech | Tecnología para el cuidado del agua 🌱

</div>

<script>

// CONTADOR DE AGUA

let contador = 38300000;

setInterval(() => {

    contador += Math.floor(Math.random() * 2500);

    document.getElementById("contadorAgua").innerHTML =
    contador.toLocaleString();

}, 1000);

// MENSAJE COMENTARIO

document.getElementById("formComentario").addEventListener("submit", function(e){

    e.preventDefault();

    alert("💙 Gracias por tu comentario y por ser parte de la familia Riego Eco Tech 🌱");

    this.reset();

});

</script>

</body>
</html> 