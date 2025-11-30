<?php
$conn = new mysqli("localhost", "root", "", "simogi");

if ($conn->connect_error) {
    die("Error: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = $_POST["username"];
    $password = $_POST["password"];
    $correo = $_POST["correo"];
    $rol = $_POST["rol"]; // NUEVO

    $sql = "INSERT INTO usuarios (username, password, correo, rol) 
            VALUES ('$usuario', '$password', '$correo', '$rol')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Usuario registrado correctamente'); window.location='login.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Registro - SIMOGI</title>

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
            background: rgba(255, 255, 255, 0.9);
            width: 370px;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        }

        h2 {
            margin-bottom: 20px;
            color: #111;
        }

        input, select {
            width: 90%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
        }

        input:focus, select:focus {
            border-color: #2563eb;
            outline: none;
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
            margin-top: 10px;
            transition: .2s;
        }

        button:hover {
            background: #1e40af;
        }

        .back {
            margin-top: 20px;
            display: inline-block;
            padding: 10px 15px;
            background: #111827;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            transition: .2s;
        }

        .back:hover {
            background: #000;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Crear Cuenta</h2>

    <form action="" method="POST">

        <input type="text" name="username" placeholder="Usuario" required>

        <input type="password" name="password" placeholder="Contraseña" required>

        <!-- CAMPO DE CORREO -->
        <input type="email" name="correo" placeholder="Correo electrónico" required>

        <!-- SELECT DE ROL -->
        <select name="rol" required>
            <option value="">Seleccione su rol</option>
            <option value="patron">Patrón</option>
            <option value="ingeniero">Ingeniero</option>
        </select>

        <button type="submit">Registrarme</button>
    </form>

    <a href="index.html" class="back">⟵ Volver al inicio</a>
</div>

</body>
</html>
