<?php
/*
 * OBSERVACIÓN DEL FLUJO DE AUTENTICACIÓN:
 * 1. Busca al usuario por su correo.
 * 2. Compara la contraseña enviada con el hash en la BD usando password_verify().
 * 3. Si es exitoso, inicializa las variables de sesión superglobales.
 */
ini_set('display_errors', 0);
error_reporting(E_ALL);
header("Content-Type: application/json");

require_once 'conexion.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['correo']) || !isset($data['password'])) {
    echo json_encode(["success" => false, "error" => "Por favor llena todos los campos"]);
    exit;
}

$correo = trim($data['correo']);
$password = trim($data['password']);

try {
    // Obtenemos el hash de la BD para compararlo
    $query = $pdo->prepare("SELECT id_usuario, nombre, password FROM Usuarios WHERE correo = ?");
    $query->execute([$correo]);
    $usuario = $query->fetch(PDO::FETCH_ASSOC);

    // Validación de credenciales
    if (!$usuario || !password_verify($password, $usuario['password'])) {
        echo json_encode(["success" => false, "error" => "Credenciales incorrectas"]);
        exit;
    }

    // Creación de la sesión autorizada
    $_SESSION['id_usuario'] = $usuario['id_usuario'];
    $_SESSION['nombre_usuario'] = $usuario['nombre'];

    echo json_encode([
        "success" => true, 
        "mensaje" => "Inicio de sesión correcto",
        "usuario" => $usuario['nombre']
    ]);
} catch (PDOException $e) {
    echo json_encode(["success" => false, "error" => "Error interno: " . $e->getMessage()]);
}
?>