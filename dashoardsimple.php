<!DOCTYPE html>
<html>
<head>
<title>Riego Eco Tech</title>

<style>
body { font-family: Arial; background: #eef; }
table { width: 100%; border-collapse: collapse; }
th, td { padding: 10px; border: 1px solid #aaa; }
th { background: green; color: white; }
.alerta { color: red; font-weight: bold; }
</style>

</head>
<body>

<h1>Datos de Sensores 🌱</h1>

<table>
<tr>
<th>Temperatura</th>
<th>Humedad Ambiente</th>
<th>Humedad Suelo</th>
<th>Fecha</th>
<th>Estado</th>
</tr>

<?php
include "config/db.php";
$result = $conn->query("SELECT * FROM sensores ORDER BY fecha DESC");

while($row = $result->fetch_assoc()) {

echo "<tr>";
echo "<td>".$row['temperatura']."</td>";
echo "<td>".$row['humedad_ambiente']."</td>";
echo "<td>".$row['humedad_suelo']."</td>";
echo "<td>".$row['fecha']."</td>";

if ($row['humedad_suelo'] < 40) {
    echo "<td class='alerta'>⚠ Regar</td>";
} else {
    echo "<td>OK</td>";
}

echo "</tr>";
}
?>

</table>

</body>
</html>