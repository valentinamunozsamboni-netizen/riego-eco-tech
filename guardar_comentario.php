<?php

include "config/db.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $nombre = $_POST['nombre'];
    $comentario = $_POST['comentario'];

    $sql = $conn->prepare("INSERT INTO comentarios (nombre, comentario) VALUES (?, ?)");

    $sql->bind_param("ss", $nombre, $comentario);

    if($sql->execute()){

        echo "

        <script>

        alert('💚 Gracias por tu comentario');

        window.location='index.php';

        </script>

        ";

    }else{

        echo "

        <script>

        alert('❌ Error al guardar comentario');

        window.location='index.php';

        </script>

        ";

    }

}
?>