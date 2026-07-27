<?php
// backend/obtener_movimientos.php
/*
 * OBSERVACIÓN DE RENDIMIENTO:
 * En lugar de cargar todos los movimientos, utiliza "LIMIT 10" para paginar o mostrar
 * solo la actividad reciente, lo cual optimiza la carga de la página.
 */
session_start();
header('Content-Type: application/json');
require 'conexion.php';

// Verificamos la sesión
if (!isset($_SESSION['id_usuario'])) {
    echo json_encode(["success" => false, "error" => "No autorizado"]);
    exit;
}

try {
    $id_usuario = $_SESSION['id_usuario'];
    
    // Buscamos los últimos movimientos de este usuario en específico
    // Ordenado de más reciente a más antiguo
    $sql = "SELECT tipo, monto, categoria, descripcion, fecha 
            FROM movimientos 
            WHERE id_usuario = :id_usuario 
            ORDER BY fecha DESC, id_movimiento DESC 
            LIMIT 10";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id_usuario' => $id_usuario]);
    $movimientos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Enviamos la lista al frontend
    echo json_encode(["success" => true, "datos" => $movimientos]);

} catch (PDOException $e) {
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
}
?>