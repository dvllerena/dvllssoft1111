<?php
/**
 * Página pública de una tienda específica
 */
define('INICIADO', true);
require_once '../config.php';
require_once '../includes/conexion.php';
require_once '../includes/funciones.php';
require_once '../includes/sesion.php';
require_once '../includes/mensajes.php';

$db = Conexion::obtenerInstancia()->getPDO();

// Obtener slug de la URL
$slug = $_GET['slug'] ?? '';

if (empty($slug)) {
    redirigir(URL_BASE);
}

// Buscar tienda
$stmt = $db->prepare("
    SELECT t.*, u.nombre as dueno_nombre 
    FROM tiendas t 
    JOIN usuarios u ON t.usuario_id = u.id 
    WHERE t.slug = ? AND t.activa = 1
");
$stmt->execute([$slug]);
$tienda = $stmt->fetch();

if (!$tienda) {
    $tituloPagina = 'Tienda no encontrada';
    require_once '../includes/header.php';
    echo '<div style="text-align: center; padding: 60px 20px;">';
    echo '<p style="font-size: 4rem;">🔍</p>';
    echo '<h2>Tienda no encontrada</h2>';
    echo '<p style="color: #64748b;">La tienda que buscas no existe o ha sido desactivada.</p>';
    echo '<a href="' . URL_BASE . '" style="display: inline-block; margin-top: 20px; padding: 12px 30px; background: #2563eb; color: white; border-radius: 25px;">Volver al inicio</a>';
    echo '</div>';
    require_once '../includes/footer.php';
    exit();
}

// Incrementar contador de visitas
$stmt = $db->prepare("UPDATE tiendas SET visitas = visitas + 1 WHERE id = ?");
$stmt->execute([$tienda['id']]);

$tituloPagina = $tienda['nombre_tienda'];

// Obtener categorías de la tienda
$stmtCats = $db->prepare("
    SELECT c.*, (SELECT COUNT(*) FROM productos WHERE categoria_id = c.id AND activo = 1) as total
    FROM categorias c 
    WHERE c.tienda_id = ? AND c.activa = 1 
    ORDER BY c.nombre
");
$stmtCats->execute([$tienda['id']]);
$categorias = $stmtCats->fetchAll();

// Filtro por categoría
$categoriaFiltro = $_GET['categoria'] ?? null;
$whereCat = '';
$params = [$tienda['id']];

if ($categoriaFiltro) {
    $stmtCat = $db->prepare("SELECT id FROM categorias WHERE slug = ? AND tienda_id = ?");
    $stmtCat->execute([$categoriaFiltro, $tienda['id']]);
    $catFiltro = $stmtCat->fetch();
    if ($catFiltro) {
        $whereCat = " AND p.categoria_id = ?";
        $params[] = $catFiltro['id'];
    }
}

// Obtener productos
$stmtProd = $db->prepare("
    SELECT p.*, 
           (SELECT ruta FROM imagenes_producto WHERE producto_id = p.id AND es_principal = 1 LIMIT 1) as imagen_principal
    FROM productos p 
    WHERE p.tienda_id = ? AND p.activo = 1 $whereCat
    ORDER BY p.destacado DESC, p.creado_en DESC
");
$stmtProd->execute($params);
$productos = $stmtProd->fetchAll();

require_once '../includes/header.php';
?>

<!-- Cabecera de la tienda -->
<div class="tienda-perfil">
    <?php if (!empty($tienda['banner'])): ?>
        <div style="height: 200px; overflow: hidden; border-radius: 8px; margin-bottom: -50px;">
            <img src="<?php echo URL_BASE . 'uploads/' . h($tienda['banner']); ?>" 
                 alt="Banner" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
    <?php endif; ?>
    
    <div class="tienda-logo" style="position: relative; z-index: 10;">
        <?php if (!empty($tienda['logo'])): ?>
            <img src="<?php echo URL_BASE . 'uploads/' . h($tienda['logo']); ?>" alt="<?php echo h($tienda['nombre_tienda']); ?>">
        <?php else: ?>
            🏪
        <?php endif; ?>
    </div>
    
    <h1 style="font-size: 2rem; margin-top: 15px;"><?php echo h($tienda['nombre_tienda']); ?></h1>
    
    <?php if (!empty($tienda['descripcion'])): ?>
        <p style="color: #64748b; max-width: 600px; margin: 10px auto;"><?php echo nl2br(h($tienda['descripcion'])); ?></p>
    <?php endif; ?>
    
    <!-- Datos de contacto -->
    <div style="display: flex; justify-content: center; gap: 20px; flex-wrap: wrap; margin-top: 15px;">
        <?php if (!empty($tienda['telefono'])): ?>
            <span>📞 <?php echo h($tienda['telefono']); ?></span>
        <?php endif; ?>
        <?php if (!empty($tienda['whatsapp'])): ?>
            <span>💬 WhatsApp: <?php echo h($tienda['whatsapp']); ?></span>
        <?php endif; ?>
        <?php if (!empty($tienda['email_contacto'])): ?>
            <span>📧 <?php echo h($tienda['email_contacto']); ?></span>
        <?php endif; ?>
        <?php if (!empty($tienda['direccion'])): ?>
            <span>📍 <?php echo h($tienda['direccion']); ?></span>
        <?php endif; ?>
    </div>
</div>

<!-- Información adicional -->
<?php if (!empty($tienda['horario']) || !empty($tienda['metodos_pago']) || !empty($tienda['politica_envio'])): ?>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px; margin-bottom: 30px;">
        <?php if (!empty($tienda['horario'])): ?>
            <div style="background: #f8fafc; padding: 20px; border-radius: 8px;">
                <h4>🕐 Horario</h4>
                <p style="color: #64748b;"><?php echo nl2br(h($tienda['horario'])); ?></p>
            </div>
        <?php endif; ?>
        <?php if (!empty($tienda['metodos_pago'])): ?>
            <div style="background: #f8fafc; padding: 20px; border-radius: 8px;">
                <h4>💳 Métodos de Pago</h4>
                <p style="color: #64748b;"><?php echo nl2br(h($tienda['metodos_pago'])); ?></p>
            </div>
        <?php endif; ?>
        <?php if (!empty($tienda['politica_envio'])): ?>
            <div style="background: #f8fafc; padding: 20px; border-radius: 8px;">
                <h4>🚚 Envíos</h4>
                <p style="color: #64748b;"><?php echo nl2br(h($tienda['politica_envio'])); ?></p>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<!-- Filtro por categorías -->
<?php if (!empty($categorias)): ?>
    <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 25px;">
        <a href="?slug=<?php echo h($tienda['slug']); ?>" 
           style="padding: 8px 16px; border-radius: 20px; <?php echo !$categoriaFiltro ? 'background: #2563eb; color: white;' : 'background: #e2e8f0;'; ?>">
            Todos
        </a>
        <?php foreach ($categorias as $cat): ?>
            <a href="?slug=<?php echo h($tienda['slug']); ?>&categoria=<?php echo h($cat['slug']); ?>" 
               style="padding: 8px 16px; border-radius: 20px; <?php echo ($categoriaFiltro === $cat['slug']) ? 'background: #2563eb; color: white;' : 'background: #e2e8f0;'; ?>">
                <?php echo h($cat['nombre']); ?> (<?php echo $cat['total']; ?>)
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Productos -->
<h2 class="seccion-titulo">
    📦 Productos 
    <?php echo $categoriaFiltro ? 'en "' . h($categoriaFiltro) . '"' : ''; ?>
    (<?php echo count($productos); ?>)
</h2>

<?php if (empty($productos)): ?>
    <div style="text-align: center; padding: 40px; background: white; border-radius: 8px;">
        <p style="font-size: 3rem;">📦</p>
        <h3>No hay productos en esta categoría</h3>
        <p style="color: #64748b;">Vuelve pronto para ver nuevas publicaciones.</p>
    </div>
<?php else: ?>
    <div class="productos-grid">
        <?php foreach ($productos as $producto): ?>
            <a href="<?php echo URL_BASE . 'producto/' . h($producto['slug']); ?>" 
               style="background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); transition: transform 0.3s;"
               onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='none'">
                <div style="height: 200px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                    <?php if (!empty($producto['imagen_principal'])): ?>
                        <img src="<?php echo URL_BASE . 'uploads/' . h($producto['imagen_principal']); ?>" 
                             alt="<?php echo h($producto['nombre']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    <?php else: ?>
                        📦
                    <?php endif; ?>
                </div>
                <div style="padding: 15px;">
                    <h4 style="margin-bottom: 5px;"><?php echo h($producto['nombre']); ?></h4>
                    <?php if (!empty($producto['descripcion_corta'])): ?>
                        <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 8px;"><?php echo h(substr($producto['descripcion_corta'], 0, 80)); ?></p>
                    <?php endif; ?>
                    <div style="font-weight: 700; font-size: 1.2rem; color: #2563eb;">
                        <?php echo formatoPrecio($producto['precio'], $producto['moneda']); ?>
                        <?php if ($producto['precio_oferta']): ?>
                            <span style="text-decoration: line-through; color: #94a3b8; font-size: 0.9rem;"><?php echo formatoPrecio($producto['precio_oferta'], $producto['moneda']); ?></span>
                        <?php endif; ?>
                    </div>
                    <?php if ($producto['destacado']): ?>
                        <span style="font-size: 0.75rem; background: #fef3c7; color: #92400e; padding: 2px 8px; border-radius: 12px;">⭐ Destacado</span>
                    <?php endif; ?>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Botón volver -->
<div style="text-align: center; margin-top: 30px;">
    <a href="<?php echo URL_BASE; ?>" style="display: inline-block; padding: 12px 30px; background: #64748b; color: white; border-radius: 25px;">
        ← Volver al Marketplace
    </a>
</div>

<?php require_once '../includes/footer.php'; ?>