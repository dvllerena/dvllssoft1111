<?php
/**
 * Cerrar sesión
 */
define('INICIADO', true);
require_once '../config.php';
require_once '../includes/sesion.php';

// Destruir sesión
$_SESSION = [];

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();

// Redirigir al inicio
header('Location: ' . URL_BASE);
exit();
?>