<?php
/**
 * Sistema de mensajes flash para notificaciones
 */

if (!defined('INICIADO')) {
    die('Acceso no autorizado');
}

/**
 * Obtener HTML del mensaje flash si existe
 */
function obtenerMensajeFlash() {
    $flash = mensajeFlash();
    if (!$flash) return '';
    
    $tipos = [
        'success' => ['icono' => '✅', 'color' => '#4CAF50', 'fondo' => '#E8F5E9'],
        'error'   => ['icono' => '❌', 'color' => '#F44336', 'fondo' => '#FFEBEE'],
        'warning' => ['icono' => '⚠️', 'color' => '#FF9800', 'fondo' => '#FFF3E0'],
        'info'    => ['icono' => 'ℹ️', 'color' => '#2196F3', 'fondo' => '#E3F2FD']
    ];
    
    $t = $tipos[$flash['tipo']] ?? $tipos['info'];
    
    return sprintf('
        <div class="mensaje-flash" style="background:%s; border-left:4px solid %s; padding:12px 20px; margin-bottom:20px; border-radius:4px; animation:slideDown 0.3s ease;">
            <span>%s</span>
            <span>%s</span>
        </div>',
        $t['fondo'],
        $t['color'],
        $t['icono'],
        h($flash['mensaje'])
    );
}
?>