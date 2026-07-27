<?php
/*
 * OBSERVACIÓN DE CICLO DE VIDA:
 * Destruye la sesión actual por completo.
 * No solo borra la variable $_SESSION, sino que también invalida la cookie de sesión en el navegador
 * para evitar secuestros de sesión (Session Hijacking).
 */
session_start();
// Limpiamos el arreglo de sesión
$_SESSION = array();

// Si se usan cookies de sesión, forzamos su expiración en el navegador
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destruimos la sesión en el servidor y redirigimos
session_destroy();
header("Location: ../login.html");
exit();
?>