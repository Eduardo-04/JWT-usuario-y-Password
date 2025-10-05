<?php
// Especificamos que la respuesta será en formato JSON
header("Content-Type: application/json");

// 1. Incluimos nuestro validador. Esta línea es el "guardia de seguridad".
require_once 'validador_jwt.php';

// 2. Llamamos a la función de validación.
// Si el token no es válido, la ejecución del script se detendrá dentro de la función.
$datos_usuario = validar_token();

// 3. Si el script llega hasta aquí, ¡el token es válido!
// Ahora podemos devolver la información protegida de forma segura.
http_response_code(200);
echo json_encode([
    "status" => "Acceso Concedido",
    "message" => "¡Token válido! Bienvenido, " . htmlspecialchars($datos_usuario['correo']) . ".",
    "datos_del_token" => $datos_usuario
]);
?>