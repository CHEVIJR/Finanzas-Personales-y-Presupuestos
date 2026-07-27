<?php
/*
 * OBSERVACIÓN DE FUNCIONALIDAD (CREATE):
 * Registra un nuevo ingreso o gasto.
 * Valida los datos esenciales (categoría, monto, fecha) antes de insertar.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');

if (!isset($_SESSION['id_usuario'])) {
    echo json_encode(["error" => "No autorizado."]);
    exit;
}

require 'conexion.php';

try {
    $json = file_get_contents('php://input');
    $datos = json_decode($json, true);

    // Validación de campos obligatorios
    if (empty($datos['id_categoria']) || empty($datos['monto']) || empty($datos['fecha'])) {
        echo json_encode(["error" => "Faltan campos obligatorios"]);
        exit;
    }

    $id_usuario = $_SESSION['id_usuario'];

    // Inserción parametrizada para seguridad
    $sql = "INSERT INTO Movimientos (id_usuario, id_categoria, monto, fecha, descripcion) 
            VALUES (:id_usuario, :id_categoria, :monto, :fecha, :descripcion)";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id_usuario'   => $id_usuario,
        ':id_categoria' => $datos['id_categoria'],
        ':monto'        => $datos['monto'],
        ':fecha'        => $datos['fecha'],
        ':descripcion'  => $datos['descripcion'] ?? '' // Uso del operador null coalescing por si viene vacío
    ]);

    echo json_encode(["success" => true, "mensaje" => "Movimiento guardado correctamente"]);
} catch (PDOException $e) {
    echo json_encode(["error" => "Error al guardar: " . $e->getMessage()]);
}
?>