<?php
/*
 * OBSERVACIÓN DE SEGURIDAD CLAVE:
 * Maneja el registro de nuevos usuarios.
 * 1. Verifica si el correo ya existe para evitar duplicados.
 * 2. Utiliza PASSWORD_BCRYPT para hashear la contraseña, cumpliendo con 
 * los más altos estándares de seguridad modernos. ¡Nunca guardar texto plano!
 */
ini_set('display_errors', 0);
error_reporting(E_ALL);
header("Content-Type: application/json");

require_once 'conexion.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['nombre']) || !isset($data['correo']) || !isset($data['password'])) {
    echo json_encode(["success" => false, "error" => "Faltan campos requeridos"]);
    exit;
}

$nombre = trim($data['nombre']);
$correo = trim($data['correo']);
$password = trim($data['password']);

try {
    // Verificación de cuenta duplicada
    $query_check = $pdo->prepare("SELECT id_usuario FROM Usuarios WHERE correo = ?");
    $query_check->execute([$correo]);
    
    if ($query_check->fetch()) {
        echo json_encode(["success" => false, "error" => "Este correo ya está registrado"]);
        exit;
    }

    // Hasheo de contraseña: Transformación criptográfica irreversible
    $password_hash = password_hash($password, PASSWORD_BCRYPT);

    // Inserción del nuevo usuario
    $query_insert = $pdo->prepare("INSERT INTO Usuarios (nombre, correo, password) VALUES (?, ?, ?)");
    if ($query_insert->execute([$nombre, $correo, $password_hash])) {
        echo json_encode(["success" => true, "mensaje" => "Usuario registrado con éxito"]);
    } else {
        echo json_encode(["success" => false, "error" => "No se pudo completar el registro"]);
    }
} catch (PDOException $e) {
    echo json_encode(["success" => false, "error" => "Error: " . $e->getMessage()]);
}
?>