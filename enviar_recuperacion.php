<?php
include "config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $correo = trim($_POST["correo"]);

    // 🔎 Buscar usuario
    $sql = "SELECT * FROM usuarios WHERE correo='$correo'";
    $res = $conn->query($sql);

    if ($res && $res->num_rows > 0) {

        $user = $res->fetch_assoc();

        // 🔐 Token seguro
        $token = bin2hex(random_bytes(32));

        // 🔗 Link de recuperación
        $link = "http://localhost/riego-eco-tech/restablecer.php?token=$token";

        // 💾 Guardar token en BD
        $update = "UPDATE usuarios SET token='$token' WHERE correo='$correo'";
        $conn->query($update);

        echo "
        <div style='
            font-family:Arial;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:#eef7ee;
        '>

            <div style='
                background:white;
                padding:40px;
                border-radius:20px;
                width:420px;
                text-align:center;
                box-shadow:0 10px 30px rgba(0,0,0,0.2);
            '>

                <h2 style='color:#0a2b5f; margin-bottom:15px;'>
                    ✔ Revisa tu correo
                </h2>

                <p style='font-size:16px; color:#333; line-height:1.6;'>
                    Si el correo <b>$correo</b> está registrado,<br>
                    hemos enviado las instrucciones para recuperar tu contraseña.
                </p>

                <p style='margin-top:20px; font-size:13px; color:#777;'>
                    Si no lo encuentras, revisa la carpeta de spam o correos no deseados.
                </p>

            </div>

        </div>
        ";

    } else {

        echo "
        <div style='
            font-family:Arial;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:#eef7ee;
        '>

            <div style='
                background:white;
                padding:40px;
                border-radius:20px;
                width:420px;
                text-align:center;
                box-shadow:0 10px 30px rgba(0,0,0,0.2);
            '>

                <h2 style='color:red;'>
                    ❌ El correo no está registrado
                </h2>

                <p style='margin-top:10px; color:#555;'>
                    Verifica e intenta nuevamente.
                </p>

            </div>

        </div>
        ";
    }
}
?>