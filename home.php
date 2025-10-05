<?php
// ¡SOLUCIÓN CLAVE! Debe ser la primera línea ejecutada.
session_start(); 

// 1. Verificar si el usuario está logueado usando la bandera 'logeado' que pusimos en el controlador
if (!isset($_SESSION['logeado']) || $_SESSION['logeado'] !== true) {
    // Redirigir al login si no está logueado
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
</head>
<body>
    <h1>Bienvenido, <?= $_SESSION['usuario_nombre_completo'] ?> 🎉</h1>
    
    <p>
        Contraseña: <br>
        <small><?= $_SESSION['usuario_pass_hash'] ?></small>
    </p>
    
    <a href='index.php'>Cerrar sesión</a>
</body>
</html>