<?php
/**
 * Funciones utilitarias del sistema
 */

if (!defined('INICIADO')) {
    die('Acceso no autorizado');
}

/**
 * Sanitizar string para salida HTML
 */
function h($string) {
    return htmlspecialchars($string, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Sanitizar para URL (slugs)
 */
function slugify($texto) {
    $texto = preg_replace('/[^a-zA-Z0-9\s-]/', '', $texto);
    $texto = trim(strtolower($texto));
    $texto = preg_replace('/[\s]+/', '-', $texto);
    $texto = preg_replace('/-+/', '-', $texto);
    return $texto;
}

/**
 * Formatear precio con moneda
 */
function formatoPrecio($precio, $moneda = 'CUP') {
    $simbolos = [
        'CUP' => '$',
        'USD' => 'US$',
        'MLC' => 'MLC',
        'EUR' => '€'
    ];
    $simbolo = $simbolos[$moneda] ?? '$';
    return $simbolo . ' ' . number_format($precio, 2, '.', ',');
}

/**
 * Redirigir a otra página
 */
function redirigir($url) {
    header("Location: " . $url);
    exit();
}

/**
 * Verificar si el usuario está logueado
 */
function estaLogueado() {
    return isset($_SESSION['usuario_id']);
}

/**
 * Verificar si es vendedor
 */
function esVendedor() {
    return isset($_SESSION['usuario_tipo']) && $_SESSION['usuario_tipo'] === 'vendedor';
}

/**
 * Verificar si es admin
 */
function esAdmin() {
    return isset($_SESSION['usuario_tipo']) && $_SESSION['usuario_tipo'] === 'admin';
}

/**
 * Obtener tienda del usuario actual
 */
function obtenerMiTienda() {
    if (!estaLogueado()) return null;
    
    $db = Conexion::obtenerInstancia()->getPDO();
    $stmt = $db->prepare("SELECT * FROM tiendas WHERE usuario_id = ? LIMIT 1");
    $stmt->execute([$_SESSION['usuario_id']]);
    return $stmt->fetch();
}

/**
 * Mostrar mensaje flash
 */
function mensajeFlash($tipo = 'info', $mensaje = '') {
    if (!empty($mensaje)) {
        $_SESSION['flash'] = ['tipo' => $tipo, 'mensaje' => $mensaje];
    } elseif (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Generar token CSRF
 */
function generarCSRF() {
    if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

/**
 * Verificar token CSRF
 */
function verificarCSRF($token) {
    if (!isset($_SESSION[CSRF_TOKEN_NAME]) || $token !== $_SESSION[CSRF_TOKEN_NAME]) {
        die('Token CSRF inválido. Posible ataque CSRF detectado.');
    }
    return true;
}

/**
 * Subir imagen a /tmp/ (como exige ETECSA)
 */
function subirImagen($archivo, $tipo = 'producto') {
    $extensiones = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $maxSize = MAX_UPLOAD_SIZE;
    
    if ($archivo['error'] !== UPLOAD_ERR_OK) {
        return ['error' => 'Error al subir el archivo. Código: ' . $archivo['error']];
    }
    
    if ($archivo['size'] > $maxSize) {
        return ['error' => 'El archivo excede el tamaño máximo de 5MB.'];
    }
    
    $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, $extensiones)) {
        return ['error' => 'Formato no permitido. Use: ' . implode(', ', $extensiones)];
    }
    
    // Crear carpeta si no existe
    if (!is_dir(RUTA_UPLOADS)) {
        mkdir(RUTA_UPLOADS, 0755, true);
    }
    
    $nombreArchivo = $tipo . '_' . time() . '_' . uniqid() . '.' . $extension;
    $rutaCompleta = RUTA_UPLOADS . $nombreArchivo;
    
    if (move_uploaded_file($archivo['tmp_name'], $rutaCompleta)) {
        return ['success' => true, 'archivo' => $nombreArchivo, 'ruta' => $rutaCompleta];
    }
    
    return ['error' => 'Error al guardar el archivo en: ' . $rutaCompleta];
}

/**
 * Generar hash de contraseña
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => PASSWORD_COST]);
}

/**
 * Verificar contraseña
 */
function verificarPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Tiempo relativo (ej: "hace 5 minutos")
 */
function tiempoRelativo($fecha) {
    $timestamp = strtotime($fecha);
    $diferencia = time() - $timestamp;
    
    if ($diferencia < 60) return 'Hace unos segundos';
    if ($diferencia < 3600) return 'Hace ' . floor($diferencia/60) . ' minutos';
    if ($diferencia < 86400) return 'Hace ' . floor($diferencia/3600) . ' horas';
    if ($diferencia < 604800) return 'Hace ' . floor($diferencia/86400) . ' días';
    
    return date('d/m/Y', $timestamp);
}
?>