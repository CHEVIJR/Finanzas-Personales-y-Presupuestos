<?php
/*
 * OBSERVACIÓN DE FUNCIONALIDAD:
 * Módulo para la recepción y almacenamiento de mensajes de contacto.
 * Procesa la información enviada por los usuarios desde el formulario HTML.
 */

// 1. CONEXIÓN: Incluimos el archivo centralizado para interactuar con la base de datos
require 'conexion.php'; 

// 2. CONTROL DE FLUJO Y ACCESO: 
// Validamos que la petición sea estrictamente por el método POST para proteger el endpoint
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 3. RECEPCIÓN DE DATOS: 
    // Capturamos las variables del formulario. Se usa el operador '??' para asignar una cadena vacía si no llega el dato.
    $nombre  = $_POST['nombre'] ?? '';
    $correo  = $_POST['correo'] ?? '';
    $motivo  = $_POST['motivo'] ?? '';
    $mensaje = $_POST['mensaje'] ?? '';

    try {
        // =================================================================
        // OBSERVACIÓN DE SEGURIDAD Y BASE DE DATOS (INSERT):
        // Se utilizan sentencias preparadas con PDO para evitar vulnerabilidades de Inyección SQL.
        // =================================================================
        $sql = "INSERT INTO mensajes_contacto (nombre, correo, motivo, mensaje) 
                VALUES (:nombre, :correo, :motivo, :mensaje)";
        $stmt = $pdo->prepare($sql);
        
        // 4. EJECUCIÓN: Vinculamos los datos capturados a los marcadores de la consulta de forma segura
        $stmt->execute([
            ':nombre'  => $nombre,
            ':correo'  => $correo,
            ':motivo'  => $motivo,
            ':mensaje' => $mensaje
        ]);

        // 5. REDIRECCIÓN EXITOSA: 
        // Si el registro se guarda correctamente, regresamos al usuario al formulario indicando éxito en la URL
        header("Location: ../contacto.html?exito=1");
        exit();

    } catch (PDOException $e) {
        // 6. MANEJO DE ERRORES: Capturamos cualquier fallo al intentar insertar el registro
        echo "Hubo un error al enviar tu mensaje: " . $e->getMessage();
    }

} else {
    // 7. PREVENCIÓN DE ACCESO DIRECTO: 
    // Si un usuario intenta acceder a este script escribiendo la URL directamente (GET),
    // lo redirigimos automáticamente a la página de contacto.
    header("Location: ../contacto.html");
    exit();
}
?>