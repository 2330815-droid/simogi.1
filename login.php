<?php
// 🔥 MOSTRAR ERRORES (evita pantalla en blanco)
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
$conn = new mysqli("localhost", "root", "", "simogi");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario  = $conn->real_escape_string($_POST["username"]);
    $password = $_POST["password"];

    /* ======================================================
       1️⃣ LOGIN DESDE TABLA USUARIOS (patrón, ingeniero, encargado)
       ====================================================== */
    $sql = "SELECT * FROM usuarios WHERE username='$usuario' AND password='$password' LIMIT 1";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();

        // Guardamos datos en sesión
        $_SESSION["id_usuario"] = $row["id"];
        $_SESSION["username"]   = $row["username"];
        $_SESSION["rol"]        = $row["rol"];

        // SI ES PATRÓN 🔥
        if ($row["rol"] == "patron") {
            $_SESSION["id_patron"] = $row["id"]; // ID dueño de la información
            header("Location: panel_patron.php");
            exit();
        }

        // SI ES INGENIERO
        if ($row["rol"] == "ingeniero") {
            header("Location: panel_ingeniero.php");
            exit();
        }

        // SI ES ENCARGADO desde tabla usuarios
        if ($row["rol"] == "encargado") {
            header("Location: panel_encargado.php");
            exit();
        }
    }


    /* ======================================================
       2️⃣ LOGIN PARA ENCARGADO DESDE TABLA ENCARGADOS
       ====================================================== */
    $sql2 = "SELECT * FROM encargados WHERE nombre='$usuario' AND password='$password' LIMIT 1";
    $res2 = $conn->query($sql2);

    if ($res2->num_rows > 0) {

        $enc = $res2->fetch_assoc();

        // Guardamos datos reales del encargado
        $_SESSION["id_usuario"] = $enc["id"];
        $_SESSION["username"]   = $enc["nombre"];
        $_SESSION["rol"]        = "encargado";

        // Este encargado pertenece a un patrón
        $_SESSION["id_patron"] = $enc["id_patron"];

        header("Location: panel_encargado.php");
        exit();
    }

    echo "<script>alert('Usuario o contraseña incorrectos');</script>";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión - SIMOGI</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;

            background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDcvOyozazqR-8LantPaxW4Vvb9Ujg4Tlh5fIIfnvniJImsLpMHaOGTMWq_RSLHKLtGAxWliSRx19K_8gEuze7t6wtB1PZXA9YxlvZ0jKChwlwoeMv2O0J8bBY8NeEUUFk59Jy-5BK_ldqfZXl6Hq5lVRzxkyOPS-IFLiAE9bFhrvE89p0Zc684YY2XILCzuGD1vYyTP8DfsmYaNsCpiL6vanePNwfRcD7Agxr79Y6Uo5NwzBYdFQxUmOudlaC60TK2gOOAS6A4HIw');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;

            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            background: rgba(255,255,255,0.9);
            width: 360px;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        }

        input {
            width: 90%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
        }

        button {
            width: 90%;
            padding: 12px;
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: .2s;
        }

        button:hover {
            background: #1e40af;
        }

        .register {
            margin-top: 15px;
            display: block;
            font-size: 14px;
            color: #2563eb;
        }

        .back {
            margin-top: 15px;
            display: inline-block;
            padding: 10px 15px;
            background: #111827;
            color: #fff;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Iniciar Sesión</h2>

    <form action="" method="POST">
        <input type="text" name="username" placeholder="Usuario" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <button type="submit">Entrar</button>
    </form>

    <a class="register" href="registro.php">¿No tienes cuenta? Regístrate aquí</a>
    <a href="index.html" class="back">⟵ Volver al inicio</a>
</div>

</body>
</html>
