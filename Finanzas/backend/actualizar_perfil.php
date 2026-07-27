<?php
// backend/actualizar_perfil.php

/* * OBSERVACIÓN DE FUNCIONALIDAD: 
 * Este endpoint maneja la actualización del nombre del usuario. 
 * Se asegura de responder en formato JSON, ideal para ser consumido por Fetch API.
 */
session_start();
header('Content-Type: application/json');

// 1. SEGURIDAD: Verificamos que el usuario tenga sesión iniciada antes de procesar
if (!isset($_SESSION['id_usuario'])) {
    echo json_encode(["success" => false, "error" => "No autorizado"]);
    exit;
}

require 'conexion.php';

try {
    // 2. RECEPCIÓN DE DATOS: Leemos el cuerpo de la petición (JSON)
    $json = file_get_contents('php://input');
    $datos = json_decode($json, true);

    // 3. VALIDACIÓN: Evitamos procesar nombres vacíos
    if (empty($datos['nombre'])) {
        echo json_encode(["success" => false, "error" => "El nombre no puede estar vacío"]);
        exit;
    }

    $id_usuario = $_SESSION['id_usuario'];
    $nuevo_nombre = trim($datos['nombre']);

    // ACTUALIZACIÓN DE REGISTROS (UPDATE) 
    // OBSERVACIÓN: Se utilizan sentencias preparadas para evitar Inyección SQL.
    $sql = "UPDATE usuarios SET nombre = :nombre WHERE id_usuario = :id_usuario";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nombre' => $nuevo_nombre,
        ':id_usuario' => $id_usuario
    ]);

    // 4. ACTUALIZACIÓN DE SESIÓN: Mantenemos la coherencia de los datos en tiempo real
    $_SESSION['nombre_usuario'] = $nuevo_nombre;

    echo json_encode(["success" => true, "mensaje" => "Perfil actualizado"]);

} catch (PDOException $e) {
    // 5. MANEJO DE ERRORES: Capturamos fallos de base de datos silenciosamente
    echo json_encode(["success" => false, "error" => "Error al actualizar: " . $e->getMessage()]);
}
?>