<?php
session_start();

// Verifica si el usuario está logueado y tiene un token en la sesión
if (!isset($_SESSION['logeado']) || !isset($_SESSION['jwt_token'])) {
    die("No has iniciado sesión o no se encontró un token. Por favor, inicia sesión primero.");
}

$token = $_SESSION['jwt_token'];
echo "<h2>Probando el token:</h2>";
echo "<p style='word-break:break-all;'><strong>Token:</strong> " . htmlspecialchars($token) . "</p>";

// Preparamos para llamar a nuestra ruta protegida
$url = "http://" . $_SERVER['HTTP_HOST'] . "/platilla_login/login-form-20/controlador/datos_protegidos.php";

// Creamos las opciones para la solicitud HTTP, incluyendo el encabezado de autorización
$options = [
    "http" => [
        "header" => "Authorization: Bearer " . $token,
        "method" => "GET"
    ]
];

$context = stream_context_create($options);

// Hacemos la llamada al endpoint protegido
$response = @file_get_contents($url, false, $context);

echo "<h2>Respuesta del Servidor Protegido:</h2>";
echo "<pre>";
// Decodificamos el JSON para mostrarlo bonito
print_r(json_decode($response));
echo "</pre>";

?>