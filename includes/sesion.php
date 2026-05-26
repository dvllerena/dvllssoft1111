<?php
/**
 * Manejo de sesiones
 * Preparado para Redis/Memcache en producción (ETECSA)
 */

if (!defined('INICIADO')) {
    die('Acceso no autorizado');
}

// Configurar sesiones según entorno
if (SESION_TIPO === 'redis') {
    ini_set('session.save_handler', 'redis');
    ini_set('session.save_path', 'tcp://' . REDIS_HOST . ':' . REDIS_PUERTO);
} elseif (SESION_TIPO === 'memcache') {
    ini_set('session.save_handler', 'memcache');
    ini_set('session.save_path', 'tcp://' . MEMCACHE_HOST . ':' . MEMCACHE_PUERTO);
}

// Configuración de sesión segura
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', (ENTORNO === 'produccion') ? 1 : 0);
ini_set('session.cookie_samesite', 'Strict');
ini_set('session.gc_maxlifetime', SESSION_LIFETIME);
ini_set('session.use_strict_mode', 1);
ini_set('session.use_only_cookies', 1);

session_name('DVLLSSOFT_SESION');
session_start();

// Regenerar ID de sesión periódicamente
if (!isset($_SESSION['ultima_regeneracion'])) {
    session_regenerate_id(true);
    $_SESSION['ultima_regeneracion'] = time();
} elseif (time() - $_SESSION['ultima_regeneracion'] > 1800) {
    session_regenerate_id(true);
    $_SESSION['ultima_regeneracion'] = time();
}
?>