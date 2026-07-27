<?php
/*
 * OBSERVACIÓN DE ARQUITECTURA:
 * Centraliza la conexión a la base de datos usando PDO (PHP Data Objects).
 * PDO es superior a mysqli original porque soporta múltiples tipos de bases de datos
 * y facilita el manejo seguro de sentencias preparadas.
 */
$host = 'localhost';
$db = 'FinanzasDB'; 
$user = 'root'; 
$password = ''; 

try {
    // Se fuerza el charset a utf8 para evitar problemas con acentos y caracteres especiales
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $password);
    // Configuración para que PDO lance excepciones en caso de error
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Si falla la conexión, devuelve un JSON limpio para que el Frontend no se rompa
    header('Content-Type: application/json');
    die(json_encode(["success" => false, "error" => "Error de conexión: " . $e->getMessage()]));
}
?>