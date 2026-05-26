<?php
/**
 * Renovación de plan de suscripción
 */
define('INICIADO', true);
require_once '../config.php';
require_once '../includes/conexion.php';
require_once '../includes/funciones.php';
require_once '../includes/sesion.php';
require_once '../includes/mensajes.php';
require_once '../includes/planes.php';

// Verificar acceso
if (!estaLogueado() || (!esVendedor() && !esAdmin())) {
    mensajeFlash('error', 'Acceso no autorizado.');
    redirigir(URL_BASE . 'auth/login.php');
}

$tituloPagina = 'Renovar Plan';
$db = Conexion::obtenerInstancia()->getPDO();
$tienda = obtenerMiTienda();

if (!$tienda) {
    mensajeFlash('info', 'Primero debes configurar tu tienda.');
    redirigir(URL_BASE . 'panel/tienda.php?nuevo=1');
}

$suscripcion = verificarSuscripcion($tienda['id']);
$planes = obtenerPlanes();
$errores = [];

// Procesar cambio de plan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION[CSRF_TOKEN_NAME]) {
        $errores[] = 'Token de seguridad inválido.';
    }
    
    $plan_id = intval($_POST['plan_id'] ?? 0);
    $plan = obtenerPlan($plan_id);
    
    if (!$plan) {
        $errores[] = 'Plan no válido.';
    }
    
    if (empty($errores)) {
        activarPlan($tienda['id'], $plan_id);
        mensajeFlash('success', '¡Plan renovado exitosamente! Has contratado el plan "' . h($plan['nombre']) . '" por ' . $plan['duracion_meses'] . ' mes(es).');
        redirigir(URL_BASE . 'panel/');
    }
}

require_once '../includes/header.php';
?>

<div class="panel-layout">
    <!-- Sidebar -->
    <aside class="panel-sidebar">
        <h3>📊 Panel</h3>
        <ul class="panel-menu">
            <li><a href="index.php">📋 Dashboard</a></li>
            <li><a href="tienda.php">🏪 Mi Tienda</a></li>
            <li><a href="categorias.php">📂 Categorías</a></li>
            <li><a href="productos.php">📦 Productos</a></li>
            <li><a href="renovar.php" class="activo">💳 Renovar Plan</a></li>
            <li><a href="configuracion.php">⚙️ Configuración</a></li>
            <li><a href="../auth/logout.php" style="color: #ef4444;">🚪 Salir</a></li>
        </ul>
    </aside>
    
    <!-- Contenido -->
    <div class="panel-content">
        <h2>💳 Estado de tu Suscripción</h2>
        
        <?php if (!empty($errores)): ?>
            <div style="background: #FFEBEE; border-left: 4px solid #F44336; padding: 15px; margin-bottom: 20px; border-radius: 4px;">
                <?php foreach ($errores as $error): ?>
                    <p style="color: #c62828; margin: 5px 0;">❌ <?php echo h($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <!-- Estado actual -->
        <div style="background: <?php echo $suscripcion['estado_suscripcion'] === 'activo' ? '#F0FDF4' : '#FEF3C7'; ?>; 
                    border-left: 4px solid <?php echo $suscripcion['estado_suscripcion'] === 'activo' ? '#22c55e' : '#F59E0B'; ?>; 
                    padding: 20px; border-radius: 8px; margin-bottom: 30px;">
            <h3 style="margin-bottom: 15px; color: <?php echo $suscripcion['estado_suscripcion'] === 'activo' ? '#166534' : '#92400E'; ?>;">
                <?php echo $suscripcion['estado_suscripcion'] === 'activo' ? '✅ Suscripción Activa' : '⚠️ Suscripción Suspendida'; ?>
            </h3>
            <p><strong>Plan actual:</strong> <?php echo h($suscripcion['plan_nombre']); ?></p>
            <p><strong>Fecha de vencimiento:</strong> <?php echo date('d/m/Y', strtotime($tienda['fecha_vencimiento_plan'])); ?></p>
            <p><strong>Tiempo restante:</strong> <?php echo tiempoRestante($tienda['fecha_vencimiento_plan']); ?></p>
            
            <?php if ($suscripcion['estado_suscripcion'] === 'suspendido'): ?>
                <p style="color: #92400E; margin-top: 10px;">⚠️ Tu tienda no es visible al público. Renueva tu plan para reactivarla.</p>
            <?php endif; ?>
        </div>
        
        <!-- Seleccionar nuevo plan -->
        <h3 style="margin-bottom: 15px;">🔄 Renovar o Cambiar Plan</h3>
        <p style="color: #64748b; margin-bottom: 20px;">Selecciona el plan que deseas contratar. El nuevo plan comenzará desde hoy.</p>
        
        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?php echo generarCSRF(); ?>">
            
            <div style="display: grid; gap: 15px; margin-bottom: 25px;">
                <?php foreach ($planes as $plan): ?>
                    <?php if ($plan['precio'] > 0): ?>
                    <label style="display: flex; align-items: center; padding: 20px; border: 2px solid <?php echo $plan['id'] == $tienda['plan_id'] ? '#2563eb' : '#e2e8f0'; ?>; 
                                  border-radius: 8px; cursor: pointer; transition: all 0.3s; background: <?php echo $plan['id'] == $tienda['plan_id'] ? '#f0f7ff' : 'white'; ?>;"
                           onmouseover="this.style.borderColor='#2563eb'" onmouseout="this.style.borderColor='<?php echo $plan['id'] == $tienda['plan_id'] ? '#2563eb' : '#e2e8f0'; ?>'">
                        <input type="radio" name="plan_id" value="<?php echo $plan['id']; ?>" 
                               <?php echo $plan['id'] == $tienda['plan_id'] ? 'checked' : ''; ?> 
                               style="margin-right: 15px; width: 20px; height: 20px;">
                        <div style="flex: 1;">
                            <strong style="font-size: 1.1rem;"><?php echo h($plan['nombre']); ?></strong>
                            <?php if ($plan['id'] == $tienda['plan_id']): ?>
                                <span style="background: #2563eb; color: white; padding: 2px 10px; border-radius: 12px; font-size: 0.75rem; margin-left: 8px;">Actual</span>
                            <?php endif; ?>
                            <p style="color: #64748b; font-size: 0.9rem; margin-top: 3px;">
                                <?php echo $plan['duracion_meses']; ?> mes(es) de servicio · <?php echo h($plan['descripcion']); ?>
                            </p>
                        </div>
                        <div style="font-weight: 700; font-size: 1.3rem; color: #2563eb; text-align: right;">
                            $<?php echo number_format($plan['precio'], 2); ?>
                            <span style="font-size: 0.8rem; color: #64748b; display: block;">CUP</span>
                        </div>
                    </label>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
            
            <!-- Información de pago -->
            <div style="background: #f8fafc; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                <h4 style="margin-bottom: 15px;">💳 Realiza tu pago por Transfermóvil</h4>
                
                <div style="background: white; padding: 20px; border-radius: 8px; border: 2px solid #2563eb; margin-bottom: 15px; text-align: center;">
                    <p style="font-size: 1rem; margin-bottom: 8px; color: #64748b;">Tarjeta para el pago:</p>
                    <p style="font-size: 1.8rem; font-weight: 700; color: #2563eb; letter-spacing: 3px; padding: 12px; background: #f0f7ff; border-radius: 8px;">
                        💳 9204 1299 7409 4817
                    </p>
                    <p style="font-size: 0.85rem; color: #64748b; margin-top: 5px;">Transfermóvil - CUP</p>
                </div>
                
                <h4 style="margin-bottom: 10px;">📋 Instrucciones:</h4>
                <ol style="margin-left: 20px; color: #334155; line-height: 1.8;">
                    <li>Realiza la transferencia por <strong>Transfermóvil</strong> al número de tarjeta indicado.</li>
                    <li>Envía el comprobante de pago al administrador:</li>
                </ol>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin: 15px 0;">
                    <div style="background: #E3F2FD; padding: 15px; border-radius: 6px; text-align: center;">
                        <p style="font-size: 1.5rem;">📧</p>
                        <p style="font-weight: 600;">Email:</p>
                        <p style="color: #2563eb; word-break: break-all;">dvazquez96@nauta.cu</p>
                    </div>
                    <a href="https://wa.me/5355737784" target="_blank" style="text-decoration: none; background: #E8F5E9; padding: 15px; border-radius: 6px; text-align: center; display: block; transition: transform 0.3s;" 
                    onmouseover="this.style.transform='scale(1.03)'" onmouseout="this.style.transform='scale(1)'">
                        <p style="font-size: 1.5rem;">💬</p>
                        <p style="font-weight: 600; color: #1e293b;">WhatsApp</p>
                        <p style="color: #25D366; font-weight: 600;">+53 55737784</p>
                        <p style="font-size: 0.8rem; color: #64748b; margin-top: 5px;">📱 Haz clic para abrir el chat</p>
                    </a>
                </div>
                
                <ol start="3" style="margin-left: 20px; color: #334155; line-height: 1.8;">
                    <li>El administrador verificará tu pago en un plazo de <strong>24 a 48 horas</strong>.</li>
                    <li>Una vez confirmado, tu plan se activará y tu tienda será visible nuevamente.</li>
                </ol>
                
                <div style="background: #FEF3C7; padding: 12px; border-radius: 6px; margin-top: 15px;">
                    <p style="color: #92400E; font-size: 0.9rem;">
                        ⚠️ <strong>Importante:</strong> Guarda tu comprobante de pago hasta que se confirme la activación. 
                        Si tienes dudas, contáctanos por WhatsApp.
                    </p>
                </div>
            </div>
            
            <button type="submit" class="btn-submit" style="background: <?php echo $suscripcion['estado_suscripcion'] === 'suspendido' ? '#22c55e' : '#2563eb'; ?>;">
                <?php echo $suscripcion['estado_suscripcion'] === 'suspendido' ? '🔓 Reactivar Mi Tienda' : '💳 Solicitar Activación del Plan'; ?>
            </button>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>