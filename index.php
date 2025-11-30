<?php
session_start();

// Si viene desde cualquier parte con ?logout=true, destruye la sesión
if (isset($_GET['logout']) && $_GET['logout'] === 'true') {
    session_destroy();
    session_start(); // Reinicia sesión vacía para evitar errores
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Bienvenido a Simogi</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&display=swap" rel="stylesheet"/>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'background-light': '#F5F5DC',
            'text-primary': '#1F2937',
          },
          fontFamily: {
            display: ['Inter', 'sans-serif'],
          },
        },
      },
    }
  </script>
</head>

<body class="font-display bg-background-light text-text-primary">

  <div class="relative flex min-h-screen flex-col">

    <div class="absolute inset-0 z-0">
      <img alt="Fondo agrícola" class="h-full w-full object-cover"
          src="https://lh3.googleusercontent.com/aida-public/AB6AXuDcvOyozazqR-8LantPaxW4Vvb9Ujg4Tlh5fIIfnvniJImsLpMHaOGTMWq_RSLHKLtGAxWliSRx19K_8gEuze7t6wtB1PZXA9YxlvZ0jKChwlwoeMv2O0J8bBY8NeEUUFk59Jy-5BK_ldqfZXl6Hq5lVRzxkyOPS-IFLiAE9bFhrvE89p0Zc684YY2XILCzuGD1vYyTP8DfsmYaNsCpiL6vanePNwfRcD7Agxr79Y6Uo5NwzBYdFQxUmOudlaC60TK2gOOAS6A4HIw"/>
      <div class="absolute inset-0 bg-black/50"></div>
    </div>

    <div class="relative z-10 flex flex-1 flex-col justify-end px-6 pb-8 text-white">

      <div class="flex flex-1 flex-col items-center justify-center text-center">
        <h1 class="text-7xl font-black tracking-tighter text-white drop-shadow-lg">SIMOGI</h1>
        <p class="mt-2 text-lg font-medium text-white/90 drop-shadow-md">
          Sistema de Monitoreo y Gestión de Invernaderos
        </p>
      </div>

      <div class="w-full">
        <p class="mb-4 text-center text-base">Accede a tu cuenta</p>

        <a href="login.php"
          class="flex w-full items-center justify-center rounded-lg bg-white/20 backdrop-blur-sm h-14 px-5 text-base font-bold text-white transition-transform duration-200 hover:scale-105 active:scale-100">
          Iniciar sesión
        </a>

        <p class="mt-6 text-center text-sm">
          ¿No tienes cuenta?
          <a href="registro.php" class="font-bold underline hover:opacity-80">Regístrate aquí</a>
        </p>
      </div>

    </div>
  </div>

</body>
</html>
