<?php
session_start();

// --- INICIA SECCIÓN JWT ---
// 1. Incluir la librería de Composer y la clase JWT.
require_once '../../vendor/autoload.php'; 
use Firebase\JWT\JWT;
// --- TERMINA SECCIÓN JWT ---

// Define la ruta base del proyecto
$BASE_URL = "/platilla_login/login-form-20";

// Incluir la clase de conexión
require_once '../../modelo/conexion.php'; 

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error_login'] = "Método no permitido.";
    header('Location: ' . $BASE_URL . '/index.php');
    exit();
}

// Obtener datos del formulario
$correo_login = trim($_POST['usuario'] ?? ''); 
$pass_login = $_POST['contrasena'] ?? ''; 

if (empty($correo_login) || empty($pass_login) || !filter_var($correo_login, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error_login'] = "Faltan datos o el formato del correo es inválido.";
    header('Location: ' . $BASE_URL . '/index.php');
    exit();
}

try {
    $pdo = Database::connect();
    
    $stmt = $pdo->prepare("SELECT id, pass, correo, nombre, apaterno, amaterno FROM usuarios WHERE correo = :correo");
    $stmt->execute([':correo' => $correo_login]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($pass_login, $usuario['pass'])) {
        
        // --- INICIAR SESIÓN (Tu código original se mantiene) ---
        $nombre_completo = $usuario['nombre'] . ' ' . $usuario['apaterno'] . ' ' . $usuario['amaterno'];
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_correo'] = $usuario['correo'];
        $_SESSION['usuario_nombre_completo'] = $nombre_completo;
        $_SESSION['logeado'] = true;
        
        // --- INICIA SECCIÓN PARA GENERAR Y GUARDAR EL JWT ---
        
        $secret_key = "TU_CLAVE_SECRETA_SUPER_SEGURA_AQUI";
        $payload = [
            'iss' => "http://localhost",    
            'aud' => "http://localhost",
            'iat' => time(),
            'exp' => time() + (60 * 60), // Expira en 1 hora
            'data' => [
                'id' => $usuario['id'],
                'correo' => $usuario['correo']
            ]
        ];

        // Genera el token JWT
        $jwt = JWT::encode($payload, $secret_key, 'HS256');

        // Guarda el token en la sesión
        $_SESSION['jwt_token'] = $jwt;

        // --- TERMINA SECCIÓN JWT ---

        // Redirige a /home.php como siempre
        header('Location: ' . $BASE_URL . '/home.php'); 
        exit();
        
    } else {
        $_SESSION['error_login'] = "⚠️ Correo o contraseña incorrectos.";
        header('Location: ' . $BASE_URL . '/index.php');
        exit();
    }

} catch (Exception $e) {
    $_SESSION['error_login'] = "Error de servidor: " . $e->getMessage();
    header('Location: ' . $BASE_URL . '/index.php');
    exit();
}
?>