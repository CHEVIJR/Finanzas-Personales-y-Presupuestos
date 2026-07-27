<?php
/*
 * OBSERVACIÓN DE SECCIÓN:
 * Endpoint de solo lectura (SELECT). Extrae el catálogo de categorías disponibles.
 * Ordena por tipo y luego por nombre para facilitar su renderizado en la interfaz.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');

if (!isset($_SESSION['id_usuario'])) {
    echo json_encode(["error" => "No autorizado."]);
    exit();
}

require 'conexion.php';

try {
    // Consulta simple sin parámetros, obtiene las categorías globales
    $sql = "SELECT id_categoria, nombre, tipo FROM Categorias ORDER BY tipo DESC, nombre ASC";
    $stmt = $pdo->query($sql);
    
    // Devuelve un array asociativo directo en JSON
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (PDOException $e) {
    echo json_encode(["error" => "Error al obtener categorías: " . $e->getMessage()]);
}
?>