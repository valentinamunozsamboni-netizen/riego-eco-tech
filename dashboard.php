<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

if(!isset($_SESSION['usuario_id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Riego Eco Tech</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body {
    font-family: Arial;
    background: #eef;
    margin: 0;
}

/* HEADER */
.header {
    background: #0a2b5f;
    color: white;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo-container {
    display: flex;
    align-items: center;
    gap: 10px;
}

.logo {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    border: 2px solid white;
}

.btn {
    background: red;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.container {
    padding: 20px;
}

.graficas {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}

.grafica {
    background: white;
    padding: 20px;
    border-radius: 10px;
    width: 32%;
}

.buscador{
    margin-top:30px;
    margin-bottom:20px;
    text-align:right;
}

#buscar{
    width:300px;
    padding:12px 18px;
    border-radius:15px;
    border:2px solid #0a2b5f;
    outline:none;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
    background: white;
}

th, td {
    padding: 10px;
    border: 1px solid #ccc;
}

th {
    background: green;
    color: white;
}

/* ESTADOS */
.seca { background: #ff4d4d; color: white; font-weight: bold; }
.media { background: #ffd966; color: black; font-weight: bold; }
.humedo { background: #66cc66; color: white; font-weight: bold; }

.riego-on { color: #00b894; font-weight: bold; }
.riego-off { color: #d63031; font-weight: bold; }

</style>

</head>

<body>

<div class="header">
    <div class="logo-container">
        <img src="img/logo.jpeg" class="logo">
        <h1>RIEGO ECO TECH</h1>
    </div>

    <a href="logout.php">
        <button class="btn">Cerrar sesión</button>
    </a>
</div>

<div class="container">

<div class="graficas">
    <div class="grafica"><canvas id="tempChart"></canvas></div>
    <div class="grafica"><canvas id="humChart"></canvas></div>
    <div class="grafica"><canvas id="soilChart"></canvas></div>
</div>

<div class="buscador">
    <input type="text" id="buscar" placeholder="🔍 Buscar...">
</div>

<table>
<tr>
<th>Temperatura</th>
<th>Humedad Ambiente</th>
<th>Humedad Suelo</th>
<th>Estado</th>
<th>Riego</th>
<th>Fecha</th>
</tr>

<tbody id="tablaDatos"></tbody>
</table>

</div>

<script>

let chart1, chart2, chart3;

async function cargarDatos() {

    const res = await fetch("api/obtener.php");
    const data = await res.json();

    let temp = [];
    let hum = [];
    let soil = [];
    let fechas = [];

    let tabla = document.getElementById("tablaDatos");
    tabla.innerHTML = "";

    data.reverse().forEach(d => {

        let estado = "";
        let clase = "";

        if (d.humedad_suelo <= 30) {
            estado = "🔴 SECO";
            clase = "seca";
        } else if (d.humedad_suelo <= 60) {
            estado = "🟡 MEDIA";
            clase = "media";
        } else {
            estado = "🟢 HUMEDO";
            clase = "humedo";
        }

        let riego = d.riego ?? "OFF";
        let claseRiego = (riego == "ON") ? "riego-on" : "riego-off";

        temp.push(parseFloat(d.temperatura));
        hum.push(parseFloat(d.humedad_ambiente));
        soil.push(parseFloat(d.humedad_suelo));
        fechas.push(d.fecha);

        tabla.innerHTML += `
        <tr>
            <td>${d.temperatura}</td>
            <td>${d.humedad_ambiente}</td>
            <td>${d.humedad_suelo}%</td>
            <td class="${clase}">${estado}</td>
            <td class="${claseRiego}">${riego}</td>
            <td>${d.fecha}</td>
        </tr>`;
    });

    crearGraficas(fechas, temp, hum, soil);
}

function crearGraficas(fechas, temp, hum, soil) {

    if(chart1) chart1.destroy();
    if(chart2) chart2.destroy();
    if(chart3) chart3.destroy();

    chart1 = new Chart(document.getElementById("tempChart"), {
        type: "line",
        data: {
            labels: fechas,
            datasets: [{ label: "Temperatura", data: temp, borderColor: "red" }]
        }
    });

    chart2 = new Chart(document.getElementById("humChart"), {
        type: "line",
        data: {
            labels: fechas,
            datasets: [{ label: "Humedad Ambiente", data: hum, borderColor: "blue" }]
        }
    });

    chart3 = new Chart(document.getElementById("soilChart"), {
        type: "line",
        data: {
            labels: fechas,
            datasets: [{ label: "Humedad Suelo", data: soil, borderColor: "green" }]
        }
    });
}

cargarDatos();
setInterval(cargarDatos, 5000);

</script>

</body>
</html>