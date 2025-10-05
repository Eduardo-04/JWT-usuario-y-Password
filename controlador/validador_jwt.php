<?php
require_once '../vendor/autoload.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

function validar_token() {
    $secret_key = "TU_CLAVE_SECRETA_SUPER_SEGURA_AQUI"; // ¡Debe ser la misma clave!
    $headers = getallheaders();

    if (!isset($headers['Authorization'])) {
        http_response_code(403);
        echo json_encode(["message" => "Acceso denegado. Se necesita un token."]);
        exit();
    }

    try {
        // Extraemos el token del formato "Bearer <token>"
        $jwt = explode(" ", $headers['Authorization'])[1];
        $decoded = JWT::decode($jwt, new Key($secret_key, 'HS256'));
        // Si el token es válido, devolvemos los datos del usuario
        return (array) $decoded->data;
    } catch (Exception $e) {
        http_response_code(401);
        echo json_encode(["message" => "Acceso denegado. Token inválido o expirado."]);
        exit();
    }
}
?>