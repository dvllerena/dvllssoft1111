<?php
/**
 * Marketplace - Solo accesible para usuarios logueados
 */
define('INICIADO', true);
require_once 'config.php';
require_once 'includes/conexion.php';
require_once 'includes/funciones.php';
require_once 'includes/sesion.php';
require_once 'includes/mensajes.php';

// Verificar que esté logueado
if (!estaLogueado()) {
    mensajeFlash('warning', 'Debes iniciar sesión para acceder al marketplace.');
    redirigir(URL_BASE . 'auth/login.php');
}

$tituloPagina = 'Marketplace';

// Obtener tiendas activas
try {
    $db = Conexion::obtenerInstancia()->getPDO();
    
    $stmtTiendas = $db->query("
        SELECT t.*, u.nombre as dueno_nombre
        FROM tiendas t
        JOIN usuarios u ON t.usuario_id = u.id
        WHERE t.activa = 1
        ORDER BY t.destacada DESC, t.creado_en DESC
        LIMIT 10
    ");
    $tiendas = $stmtTiendas->fetchAll();
    
} catch (PDOException $e) {
    $tiendas = [];
}

require_once 'includes/header.php';
?>

<!-- HERO pequeño -->
<section style="background: linear-gradient(135deg, #2563eb, #10b981); color: white; padding: 30px 20px; text-align: center; margin-bottom: 30px; border-radius: 12px;">
    <h1 style="font-size: 1.8rem; margin-bottom: 5px;">🛒 dvllssoft Market</h1>
    <p style="opacity: 0.9;">Descubre tiendas locales y sus mejores productos</p>
    <?php if (esVendedor()): ?>
        <a href="panel/" style="display: inline-block; margin-top: 10px; background: white; color: #2563eb; padding: 10px 25px; border-radius: 25px; font-weight: 600;">📊 Ir a Mi Panel</a>
    <?php endif; ?>
</section>

<h2 class="seccion-titulo">🏪 Tiendas en dvllssoft Market</h2>

<?php if (empty($tiendas)): ?>
    <div style="text-align: center; padding: 50px 20px; background: white; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <p style="font-size: 3rem;">🏪</p>
        <h3>Aún no hay tiendas registradas</h3>
        <p style="color: #64748b; margin: 10px 0;">¡Sé el primero en abrir tu tienda!</p>
        <?php if (esVendedor()): ?>
            <a href="panel/tienda.php?nuevo=1" class="btn-primario" style="display: inline-block; padding: 12px 25px; border-radius: 25px; margin-top: 10px;">Crear Mi Tienda</a>
        <?php else: ?>
            <p style="color: #64748b;">Regístrate como vendedor para crear tu tienda.</p>
        <?php endif; ?>
    </div>
<?php else: ?>
    <?php foreach ($tiendas as $tienda): ?>
        <div class="tarjeta-tienda">
            <div class="tienda-header">
                <div class="tienda-logo">
                    <?php if (!empty($tienda['logo'])): ?>
                        <img src="<?php echo URL_BASE . 'uploads/' . h($tienda['logo']); ?>" alt="<?php echo h($tienda['nombre_tienda']); ?>">
                    <?php else: ?>
                        🏪
                    <?php endif; ?>
                </div>
                <div class="tienda-info">
                    <h3><?php echo h($tienda['nombre_tienda']); ?></h3>
                    <p><?php echo h(substr($tienda['descripcion'] ?? 'Tienda en dvllssoft Market', 0, 100)); ?></p>
                </div>
            </div>
            
            <?php
            $stmtProd = $db->prepare("
                SELECT p.*, 
                       (SELECT ruta FROM imagenes_producto WHERE producto_id = p.id AND es_principal = 1 LIMIT 1) as imagen_principal
                FROM productos p
                WHERE p.tienda_id = ? AND p.activo = 1
                ORDER BY p.destacado DESC, p.creado_en DESC
                LIMIT ?
            ");
            $stmtProd->execute([$tienda['id'], PRODUCTOS_DESTACADOS]);
            $productos = $stmtProd->fetchAll();
            ?>
            
            <?php if (!empty($productos)): ?>
                <div class="productos-vitrina">
                    <?php foreach ($productos as $producto): ?>
                        <a href="<?php echo URL_BASE . 'producto/' . h($producto['slug']); ?>" class="tarjeta-producto">
                            <div class="producto-imagen">
                                <?php if (!empty($producto['imagen_principal'])): ?>
                                    <img src="<?php echo URL_BASE . 'uploads/' . h($producto['imagen_principal']); ?>" 
                                         alt="<?php echo h($producto['nombre']); ?>">
                                <?php else: ?>
                                    📦
                                <?php endif; ?>
                            </div>
                            <div class="producto-info">
                                <h4><?php echo h($producto['nombre']); ?></h4>
                                <div class="producto-precio"><?php echo formatoPrecio($producto['precio'], $producto['moneda']); ?></div>
                                <div class="producto-tienda"><?php echo h($tienda['nombre_tienda']); ?></div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 20px; color: #64748b;">
                    <p>📦 Esta tienda aún no tiene productos publicados</p>
                </div>
            <?php endif; ?>
            
            <a href="<?php echo URL_BASE . 'tienda/' . h($tienda['slug']); ?>" class="btn-ver-tienda">
                Ver tienda completa →
            </a>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>