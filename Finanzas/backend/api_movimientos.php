<?php
/*
 * OBSERVACIÓN FUNCIONAL (DASHBOARD):
 * Este es uno de los scripts más importantes. Combina dos consultas pesadas:
 * 1. Calcula los totales (ingresos, gastos, saldo) delegando el cálculo a la base de datos (SUM).
 * 2. Obtiene el historial detallado de movimientos.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// En producción, display_errors debe estar en 0
ini_set('display_errors', 0);
error_reporting(E_ALL);
header("Content-Type: application/json");

if (!isset($_SESSION['id_usuario'])) {
    echo json_encode(["success" => false, "error" => "No autorizado."]);
    exit();
}

$id_usuario = $_SESSION['id_usuario'];
require_once 'conexion.php';

try {
    // =================================================================
    // CORRECCIÓN 1: Unimos Categorias (c) a Movimientos (m) para poder leer el c.tipo en los totales.
    // LÓGICA: Se usa la condicional CASE de SQL para sumar por separado según el tipo.
    // =================================================================
    $query_totales = $pdo->prepare("
        SELECT 
            SUM(CASE WHEN LOWER(TRIM(c.tipo)) = 'ingreso' THEN m.monto ELSE 0 END) as ingresos,
            SUM(CASE WHEN LOWER(TRIM(c.tipo)) = 'gasto' THEN m.monto ELSE 0 END) as gastos
        FROM movimientos m
        LEFT JOIN Categorias c ON m.id_categoria = c.id_categoria
        WHERE m.id_usuario = ?
    ");
    $query_totales->execute([$id_usuario]);
    $totales = $query_totales->fetch(PDO::FETCH_ASSOC);

    // Calculamos el saldo final en PHP
    $ingresos = floatval($totales['ingresos'] ?? 0);
    $gastos = floatval($totales['gastos'] ?? 0);
    $saldo = $ingresos - $gastos;

    // =================================================================
    // CORRECCIÓN 2: Extraemos c.tipo (de la tabla Categorias) en lugar del tipo de la tabla movimientos.
    // LÓGICA: LEFT JOIN asegura que traigamos la información cruzada de ambas tablas.
    // =================================================================
    $query_movimientos = $pdo->prepare("
        SELECT m.id_movimiento, m.fecha, c.nombre AS categoria, m.descripcion, m.monto, c.tipo 
        FROM movimientos m
        LEFT JOIN Categorias c ON m.id_categoria = c.id_categoria
        WHERE m.id_usuario = ? 
        ORDER BY m.fecha DESC
    ");
    $query_movimientos->execute([$id_usuario]);
    $movimientos = $query_movimientos->fetchAll(PDO::FETCH_ASSOC);

    // Estructuramos la respuesta con dos nodos clave: 'totales' y 'movimientos'
    echo json_encode([
        "success" => true,
        "totales" => ["ingresos" => $ingresos, "gastos" => $gastos, "saldo" => $saldo],
        "movimientos" => $movimientos
    ]);
} catch (PDOException $e) {
    echo json_encode(["success" => false, "error" => "Error en la base de datos: " . $e->getMessage()]);
}
?>