<?php
session_start(); // <--- Iniciamos sesión para pasar mensaje al login

// 1. Incluir la clase de conexión
require_once '../../modelo/conexion.php';

// 2. Verificar método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Método no permitido");
}

// 3. Sanitizar y obtener datos
$correo = htmlspecialchars($_POST['correo'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8');
$pass = $_POST['pass'] ?? ''; // No sanitizar para hash
$nombre = htmlspecialchars($_POST['nombre'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8');
$apaterno = htmlspecialchars($_POST['apaterno'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8');
$amaterno = htmlspecialchars($_POST['amaterno'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8');

// 4. Validaciones

// Verificar que no estén vacíos
if (empty($correo) || empty($pass) || empty($nombre) || empty($apaterno) || empty($amaterno)) {
    die("Todos los campos son obligatorios");
}

// Validar correo Unach
if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || !str_ends_with($correo, '@unach.mx')) {
    die("El correo electrónico debe ser válido y pertenecer a Unach (@unach.mx)");
}

// Validar contraseña
$patron = "/^[A-Z](?=.*\d)(?=.*[\W_]).{9,}$/"; 
// Explicación:
// ^[A-Z]      -> Empieza con mayúscula
// (?=.*\d)    -> Al menos un número
// (?=.*[\W_]) -> Al menos un símbolo
// .{9,}       -> Al menos 9 caracteres más (sumando la inicial = 10 mínimo)
if (!preg_match($patron, $pass)) {
    die("La contraseña debe empezar con mayúscula, contener al menos un número, un símbolo y tener al menos 10 caracteres. Ejemplo: Unach\$2025");
}

try {
    // 5. Crear instancia de la Base de Datos
    $database = new Database();
    $pdo = $database->connect();

    // 6. Verificar si el correo ya existe
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE correo = :correo");
    $stmt->execute([':correo' => $correo]);
    
    if ($stmt->rowCount() > 0) {
        die("El correo electrónico ya está registrado");
    }

    // 7. Encriptar contraseña
    $password_hash = password_hash($pass, PASSWORD_DEFAULT);

    // 8. Insertar registro
    $sql = "INSERT INTO usuarios (correo, pass, nombre, apaterno, amaterno, fecha_registro) 
            VALUES (:correo, :pass, :nombre, :apaterno, :amaterno, NOW())";

    $stmt = $pdo->prepare($sql);
    $resultado = $stmt->execute([
        ':correo' => $correo,
        ':pass' => $password_hash,
        ':nombre' => $nombre,
        ':apaterno' => $apaterno,
        ':amaterno' => $amaterno
    ]);

    if ($resultado) {
        // 9. Guardar mensaje en sesión
        $_SESSION['mensaje_exitoso'] = "✅ Registro exitoso. Ahora puedes iniciar sesión.";
        
        // 10. Redirigir al login
        header('Location: ../../index.php'); // Ajusta la ruta según tu estructura
        exit();
    } else {
        die("Error al registrar el usuario");
    }

} catch (PDOException $e) {
    die("Error en la base de datos: " . $e->getMessage());
}
?>
