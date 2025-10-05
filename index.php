<?php
session_start();

// Inicializar variable de mensaje
$mensaje = "";

// --- 1. Manejar Mensaje de Registro Exitoso (Viene del controlador de registro) ---
if (isset($_SESSION['mensaje_exitoso'])) {
    $mensaje .= "<p style='color:green; text-align:center; margin-bottom:15px;'>" . $_SESSION['mensaje_exitoso'] . "</p>";
    unset($_SESSION['mensaje_exitoso']); // Lo borramos
}

// --- 2. Manejar Mensaje de Error de Login (Viene de controlador_login.php) ---
if (isset($_SESSION['error_login'])) {
    $mensaje .= "<p style='color:red; text-align:center; margin-bottom:15px;'>" . $_SESSION['error_login'] . "</p>";
    unset($_SESSION['error_login']); // Lo borramos
}

// ⚠️ IMPORTANTE: TODO EL CÓDIGO 'if ($_SERVER["REQUEST_METHOD"] == "POST") { ... }' 
// Y TODA LA LÓGICA DE VALIDACIÓN DE CORREO Y PATRÓN DE CONTRASEÑA DEBEN SER ELIMINADOS DE AQUÍ.
// Esa lógica ahora está en el archivo controlador/scripts/controlador_login.php

?>
<!doctype html>
<html lang="es">
  <head>
    <title>Login</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="controlador/css/style.css">
  </head>
  <body class="img js-fullheight" style="background-image: url(vista/images/fondo.jpg);">

    <section class="ftco-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 text-center mb-5">
                    <h2 class="heading-section">Iniciar sesión</h2>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-4">
                    <div class="login-wrap p-0">
                        <h3 class="mb-4 text-center">Bienvenido</h3>

                        <div style="text-align:center;">
                            <?= $mensaje ?> </div>

                        <form action="./controlador/scripts/controlador_login.php" method="POST" class="signin-form">
                            <div class="form-group">
                                <input type="text" class="form-control" name="usuario" placeholder="Correo electrónico" required>
                            </div>
                            <div class="form-group">
                                <input id="password-field" type="password" class="form-control" name="contrasena" placeholder="Contraseña" required>
                                <span toggle="#password-field" class="fa fa-fw fa-eye field-icon toggle-password"></span>
                            </div>
                            <div class="form-group">
                                <button type="submit" class="form-control btn btn-primary submit px-3">Iniciar Sesión</button>
                            </div>
                            <div style="text-align: center; margin-top: 15px;">
                                <a class="registro-link" href="./vista/registro.php">¿Todavía no tienes una cuenta? Regístrate</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="controlador/js/jquery.min.js"></script>
    <script src="controlador/js/popper.js"></script>
    <script src="controlador/js/bootstrap.min.js"></script>
    <script src="controlador/js/main.js"></script>

  </body>
</html>