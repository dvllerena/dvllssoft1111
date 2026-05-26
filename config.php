<?php
/**
 * Configuración principal del sitio
 * dvllssoft.nat.cu - Marketplace Multi-Tienda
 * Cumple con requisitos ETECSA - MariaDB 10.3.27
 */

// Evitar acceso directo
if (!defined('INICIADO')) {
    die('Acceso no autorizado');
}

// ============================================
// ENTORNO (cambiar a 'produccion' al subir)
// ============================================
define('ENTORNO', 'desarrollo'); // 'desarrollo' o 'produccion'

// ============================================
// RUTAS DEL SISTEMA
// ============================================
define('RUTA_BASE', __DIR__);
define('RUTA_HTDOCS', RUTA_BASE); 
// En producción: /srv/www/www.dvllssoft.nat.cu/htdocs/
define('RUTA_TMP', RUTA_BASE . '/uploads/'); 
// En producción: /srv/www/www.dvllssoft.nat.cu/tmp/
define('RUTA_PKI', RUTA_BASE . '/pki/'); 
// En producción: /srv/www/www.dvllssoft.nat.cu/pki/
define('RUTA_UPLOADS', RUTA_BASE . '/uploads/');

// ============================================
// URL DEL SITIO
// ============================================
define('URL_BASE', 'http://localhost/dvllssoft/'); 
// En producción: https://www.dvllssoft.nat.cu/
define('URL_HTTPS', 'https://localhost/dvllssoft/'); 
// En producción: https://www.dvllssoft.nat.cu/

// ============================================
// BASE DE DATOS (MariaDB 10.3.27 - ETECSA)
// ============================================
define('DB_TIPO', 'mariadb');
define('DB_HOST', 'localhost'); 
// En producción: 192.168.12.48
define('DB_PUERTO', '3306');
define('DB_NOMBRE', 'proyectoalmasdb');
define('DB_USUARIO', 'root'); 
// En producción: proyectoalmasdbo
define('DB_PASSWORD', ''); 
// En producción: dvllssoftdb
define('DB_CHARSET', 'utf8mb4');
define('DB_COLLATION', 'utf8mb4_unicode_ci');

// ============================================
// CORREO (SMTP Relay ETECSA)
// ============================================
define('SMTP_HOST', 'localhost'); // 127.0.0.1
define('SMTP_PUERTO', 25);
define('SMTP_AUTH', false);
define('EMAIL_FROM', 'dvazquez96@nauta.cu'); // Autorizado por ETECSA

// ============================================
// SESIONES (Redis/Memcache en producción)
// ============================================
define('SESION_TIPO', 'archivo'); // 'archivo', 'redis', 'memcache'
define('REDIS_HOST', 'localhost');
define('REDIS_PUERTO', 6379);
define('MEMCACHE_HOST', 'localhost');
define('MEMCACHE_PUERTO', 11211);

// ============================================
// SEGURIDAD
// ============================================
define('CSRF_TOKEN_NAME', 'csrf_token');
define('PASSWORD_COST', 12); // Costo para bcrypt
define('SESSION_LIFETIME', 86400); // 24 horas
define('MAX_INTENTOS_LOGIN', 5); // Máximos intentos de login
define('TIEMPO_BLOQUEO', 900); // 15 minutos de bloqueo

// ============================================
// CAPTCHA
// ============================================
define('CAPTCHA_LONGITUD', 6);
define('CAPTCHA_EXPIRA', 300); // 5 minutos

// ============================================
// LÍMITES
// ============================================
define('MAX_UPLOAD_SIZE', 5242880); // 5MB
define('PRODUCTOS_DESTACADOS', 4); // Productos por tienda en portada
define('TIENDAS_POR_PAGINA', 10);


// ============================================
// PLANES Y PAGOS
// ============================================
define('MES_GRATIS', true); // ¿Incluir mes gratis?
define('MONEDA_PAGO', 'CUP');
define('METODOS_PAGO_PERMITIDOS', ['Transfermóvil', 'Enzona', 'Efectivo']);


// ============================================
// ZONA HORARIA (Cuba)
// ============================================
date_default_timezone_set('America/Havana');

// ============================================
// REPORTE DE ERRORES
// ============================================
if (ENTORNO === 'desarrollo') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', RUTA_BASE . '/logs/error.log');
}
?>
