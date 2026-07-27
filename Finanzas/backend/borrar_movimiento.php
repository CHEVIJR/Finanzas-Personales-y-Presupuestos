<?php
/*
 * OBSERVACIÓN DE SEGURIDAD:
 * Endpoint para eliminar (DELETE) un registro. 
 * Excelente práctica al requerir obligatoriamente el 'id_usuario' en el WHERE, 
 * evitando que un usuario malicioso elimine registros de otros alterando el 'id_movimiento'.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');

if (!isset($_SESSION['id_usuario'])) {
    echo json_encode(["error" => "No autorizado."]);
    exit();
}

$id_usuario = $_SESSION['id_usuario'];
require 'conexion.php';

try {
    $json = file_get_contents('php://input');
    $datos = json_decode($json, true);

    if (empty($datos['id_movimiento'])) {
        echo json_encode(["error" => "No se proporcionó el ID"]);
        exit;
    }

    // Seguridad: El movimiento debe ser del usuario autenticado
    $sql = "DELETE FROM movimientos WHERE id_movimiento = :id_movimiento AND id_usuario = :id_usuario";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id_movimiento' => $datos['id_movimiento'],
        ':id_usuario'    => $id_usuario
    ]);

    // Verificamos si realmente se eliminó alguna fila
    if ($stmt->rowCount() > 0) {
        echo json_encode(["success" => true, "mensaje" => "Movimiento eliminado"]);
    } else {
        echo json_encode(["error" => "No existe el registro o no posees los permisos."]);
    }
} catch (PDOException $e) {
    echo json_encode(["error" => "Error al borrar: " . $e->getMessage()]);
}
?>