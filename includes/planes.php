<?php
/**
 * Funciones para gestión de planes y pagos
 */

if (!defined('INICIADO')) {
    die('Acceso no autorizado');
}

/**
 * Obtener todos los planes disponibles
 */
function obtenerPlanes() {
    $db = Conexion::obtenerInstancia()->getPDO();
    $stmt = $db->query("SELECT * FROM planes WHERE activo = 1 ORDER BY duracion_meses ASC");
    return $stmt->fetchAll();
}

/**
 * Obtener plan por ID
 */
function obtenerPlan($plan_id) {
    $db = Conexion::obtenerInstancia()->getPDO();
    $stmt = $db->prepare("SELECT * FROM planes WHERE id = ?");
    $stmt->execute([$plan_id]);
    return $stmt->fetch();
}

/**
 * Verificar estado de suscripción de una tienda
 */
function verificarSuscripcion($tienda_id) {
    $db = Conexion::obtenerInstancia()->getPDO();
    $stmt = $db->prepare("
        SELECT t.estado_suscripcion, t.fecha_vencimiento_plan, p.nombre as plan_nombre
        FROM tiendas t
        JOIN planes p ON t.plan_id = p.id
        WHERE t.id = ?
    ");
    $stmt->execute([$tienda_id]);
    $suscripcion = $stmt->fetch();
    
    // Si está activo pero ya venció, suspender
    if ($suscripcion && $suscripcion['estado_suscripcion'] === 'activo') {
        if (strtotime($suscripcion['fecha_vencimiento_plan']) < time()) {
            suspenderTienda($tienda_id);
            $suscripcion['estado_suscripcion'] = 'suspendido';
        }
    }
    
    return $suscripcion;
}

/**
 * Activar plan para una tienda
 */
function activarPlan($tienda_id, $plan_id) {
    $db = Conexion::obtenerInstancia()->getPDO();
    $plan = obtenerPlan($plan_id);
    
    $fecha_inicio = date('Y-m-d H:i:s');
    $fecha_vencimiento = date('Y-m-d H:i:s', strtotime("+{$plan['duracion_meses']} months"));
    
    $stmt = $db->prepare("
        UPDATE tiendas SET 
            plan_id = ?,
            fecha_inicio_plan = ?,
            fecha_vencimiento_plan = ?,
            estado_suscripcion = 'activo',
            activa = 1
        WHERE id = ?
    ");
    $stmt->execute([$plan_id, $fecha_inicio, $fecha_vencimiento, $tienda_id]);
    
    return true;
}

/**
 * Suspender tienda por falta de pago
 */
function suspenderTienda($tienda_id) {
    $db = Conexion::obtenerInstancia()->getPDO();
    $stmt = $db->prepare("
        UPDATE tiendas SET 
            estado_suscripcion = 'suspendido',
            activa = 0
        WHERE id = ?
    ");
    $stmt->execute([$tienda_id]);
}

/**
 * Reactivar tienda después de pago
 */
function reactivarTienda($tienda_id, $plan_id) {
    activarPlan($tienda_id, $plan_id);
}

/**
 * Obtener tiempo restante de suscripción
 */
function tiempoRestante($fecha_vencimiento) {
    $restante = strtotime($fecha_vencimiento) - time();
    
    if ($restante <= 0) return 'Vencido';
    
    $dias = floor($restante / 86400);
    $meses = floor($dias / 30);
    $dias_restantes = $dias % 30;
    
    if ($meses > 0) {
        return "{$meses} mes(es) y {$dias_restantes} días";
    }
    return "{$dias} días";
}
?>