<?php
/*
 * OBSERVACIÓN GENERAL:
 * Modifica el límite de presupuesto mensual del usuario.
 * Sigue la misma estructura segura que el perfil: verifica sesión, valida datos y actualiza usando PDO.
 */
session_start();
header('Content-Type: application/json');

// 1. Verificamos sesión para proteger el endpoint
if (!isset($_SESSION['id_usuario'])) {
    echo json_encode(["success" => false, "error" => "No autorizado"]);
    exit();
}

// 2. Conectamos a la base de datos
require_once 'conexion.php'; 

// 3. Recibimos los datos del fetch (JS)
$datos = json_decode(file_get_contents("php://input"), true);

// VALIDACIÓN ESTRICTA: Aseguramos que el límite exista y sea un número válido
if (!isset($datos['limite']) || !is_numeric($datos['limite'])) {
    echo json_encode(["success" => false, "error" => "Límite inválido"]);
    exit();
}

// Convertimos a float por seguridad y precisión financiera
$nuevo_limite = floatval($datos['limite']);
$id_usuario = $_SESSION['id_usuario'];

// 4. Actualizamos el límite en la base de datos (Usando PDO)
try {
    $query = "UPDATE usuarios SET presupuesto_limite = ? WHERE id_usuario = ?";
    $stmt = $pdo->prepare($query);
    
    if ($stmt->execute([$nuevo_limite, $id_usuario])) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "error" => "No se pudo actualizar el registro."]);
    }
} catch (PDOException $e) {
    echo json_encode(["success" => false, "error" => "Error de BD: " . $e->getMessage()]);
}
?>