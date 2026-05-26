<?php
/**
 * Panel de control del vendedor
 */
define('INICIADO', true);
require_once '../config.php';
require_once '../includes/conexion.php';
require_once '../includes/funciones.php';
require_once '../includes/sesion.php';
require_once '../includes/mensajes.php';
require_once '../includes/planes.php';

// Verificar acceso
if (!estaLogueado()) {
    mensajeFlash('warning', 'Debes iniciar sesión para acceder al panel.');
    redirigir(URL_BASE . 'auth/login.php');
}

if (!esVendedor() && !esAdmin()) {
    mensajeFlash('error', 'No tienes permisos para acceder al panel de vendedor.');
    redirigir(URL_BASE);
}

$tituloPagina = 'Panel de Control';
$db = Conexion::obtenerInstancia()->getPDO();

// Obtener tienda del usuario
$tienda = obtenerMiTienda();

// Si no tiene tienda, redirigir a crear una
if (!$tienda && esVendedor()) {
    mensajeFlash('info', 'Primero debes configurar tu tienda.');
    redirigir(URL_BASE . 'panel/tienda.php?nuevo=1');
}

// Estadísticas rápidas
$totalProductos = 0;
$totalCategorias = 0;
$productosDestacados = 0;
$suscripcion = null;

if ($tienda) {
    $stmt = $db->prepare("SELECT COUNT(*) FROM productos WHERE tienda_id = ? AND activo = 1");
    $stmt->execute([$tienda['id']]);
    $totalProductos = $stmt->fetchColumn();
    
    $stmt = $db->prepare("SELECT COUNT(*) FROM categorias WHERE tienda_id = ? AND activa = 1");
    $stmt->execute([$tienda['id']]);
    $totalCategorias = $stmt->fetchColumn();
    
    $stmt = $db->prepare("SELECT COUNT(*) FROM productos WHERE tienda_id = ? AND destacado = 1 AND activo = 1");
    $stmt->execute([$tienda['id']]);
    $productosDestacados = $stmt->fetchColumn();
    
    // Verificar suscripción
    $suscripcion = verificarSuscripcion($tienda['id']);
}

require_once '../includes/header.php';
?>

<div class="panel-layout">
    <!-- Sidebar -->
    <aside class="panel-sidebar">
        <h3>📊 Panel</h3>
        <ul class="panel-menu">
            <li><a href="index.php" class="activo">📋 Dashboard</a></li>
            <li><a href="tienda.php">🏪 Mi Tienda</a></li>
            <li><a href="categorias.php">📂 Categorías</a></li>
            <li><a href="productos.php">📦 Productos</a></li>
            <li><a href="renovar.php">💳 Renovar Plan</a></li>
            <li><a href="configuracion.php">⚙️ Configuración</a></li>
            <li><a href="../auth/logout.php" style="color: #ef4444;">🚪 Salir</a></li>
        </ul>
    </aside>
    
    <!-- Contenido -->
    <div class="panel-content">
        <h2>📋 Dashboard</h2>
        <p style="color: #64748b; margin-bottom: 25px;">Bienvenido, <?php echo h($_SESSION['usuario_nombre']); ?></p>
        
        <?php if ($tienda && $suscripcion && $suscripcion['estado_suscripcion'] === 'suspendido'): ?>
            <div style="background: #FEF3C7; border-left: 4px solid #F59E0B; padding: 15px; margin-bottom: 20px; border-radius: 4px;">
                <p style="color: #92400E; margin: 0;">
                    ⚠️ <strong>Tu tienda está suspendida</strong> por falta de pago. 
                    Los productos no son visibles al público. 
                    <a href="renovar.php" style="color: #2563eb; font-weight: 600;">Renueva tu plan ahora →</a>
                </p>
            </div>
        <?php endif; ?>
        
        <?php if (!$tienda): ?>
            <div style="text-align: center; padding: 40px;">
                <p style="font-size: 3rem;">🏪</p>
                <h3>¡Configura tu tienda!</h3>
                <p style="color: #64748b;">Completa la información de tu negocio para empezar a vender.</p>
                <a href="tienda.php?nuevo=1" class="btn-submit" style="display: inline-block; margin-top: 15px; width: auto; padding: 12px 30px;">Crear Mi Tienda</a>
            </div>
        <?php else: ?>
            <!-- Tarjetas de estadísticas -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 30px;">
                <div style="background: #E3F2FD; padding: 20px; border-radius: 8px; border-left: 4px solid #2196F3;">
                    <p style="font-size: 2rem; font-weight: bold; color: #1565C0;"><?php echo $totalProductos; ?></p>
                    <p style="color: #1565C0;">Productos activos</p>
                </div>
                
                <div style="background: #E8F5E9; padding: 20px; border-radius: 8px; border-left: 4px solid #4CAF50;">
                    <p style="font-size: 2rem; font-weight: bold; color: #2E7D32;"><?php echo $totalCategorias; ?></p>
                    <p style="color: #2E7D32;">Categorías</p>
                </div>
                
                <div style="background: #FFF3E0; padding: 20px; border-radius: 8px; border-left: 4px solid #FF9800;">
                    <p style="font-size: 2rem; font-weight: bold; color: #E65100;"><?php echo $productosDestacados; ?></p>
                    <p style="color: #E65100;">Productos destacados</p>
                </div>
                
                <div style="background: #F3E5F5; padding: 20px; border-radius: 8px; border-left: 4px solid #9C27B0;">
                    <p style="font-size: 2rem; font-weight: bold; color: #6A1B9A;"><?php echo $tienda['visitas']; ?></p>
                    <p style="color: #6A1B9A;">Visitas a tu tienda</p>
                </div>
                
                <?php if ($suscripcion): ?>
                <?php 
                $estadoColor = $suscripcion['estado_suscripcion'] === 'activo' ? '#22c55e' : '#ef4444';
                $estadoFondo = $suscripcion['estado_suscripcion'] === 'activo' ? '#F0FDF4' : '#FEF2F2';
                ?>
                <div style="background: <?php echo $estadoFondo; ?>; padding: 20px; border-radius: 8px; border-left: 4px solid <?php echo $estadoColor; ?>;">
                    <p style="font-size: 1.5rem; font-weight: bold; color: <?php echo $estadoColor; ?>;">
                        <?php echo $suscripcion['estado_suscripcion'] === 'activo' ? '✅ Activo' : '⚠️ Suspendido'; ?>
                    </p>
                    <p style="color: <?php echo $estadoColor; ?>;">Plan: <?php echo h($suscripcion['plan_nombre']); ?></p>
                    <p style="font-size: 0.8rem; color: #64748b;">Vence: <?php echo date('d/m/Y', strtotime($tienda['fecha_vencimiento_plan'])); ?></p>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Acciones rápidas -->
            <h3 style="margin-bottom: 15px;">⚡ Acciones rápidas</h3>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="productos.php?accion=nuevo" class="btn-submit" style="width: auto; padding: 10px 20px;">➕ Nuevo Producto</a>
                <a href="categorias.php?accion=nueva" class="btn-submit" style="width: auto; padding: 10px 20px; background: #10b981;">📂 Nueva Categoría</a>
                <a href="../tienda/<?php echo h($tienda['slug']); ?>" target="_blank" class="btn-submit" style="width: auto; padding: 10px 20px; background: #6366f1;">👁️ Ver mi Tienda</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>