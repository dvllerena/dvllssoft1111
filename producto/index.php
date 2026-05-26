<?php
/**
 * Página de producto individual
 */
define('INICIADO', true);
require_once '../config.php';
require_once '../includes/conexion.php';
require_once '../includes/funciones.php';
require_once '../includes/sesion.php';
require_once '../includes/mensajes.php';

$db = Conexion::obtenerInstancia()->getPDO();

// Obtener slug
$slug = $_GET['slug'] ?? '';

if (empty($slug)) {
    redirigir(URL_BASE);
}

// Buscar producto con datos de tienda
$stmt = $db->prepare("
    SELECT p.*, t.nombre_tienda, t.slug as tienda_slug, t.logo as tienda_logo,
           t.telefono as tienda_telefono, t.whatsapp as tienda_whatsapp, 
           t.email_contacto as tienda_email, t.direccion as tienda_direccion,
           c.nombre as categoria_nombre, c.slug as categoria_slug
    FROM productos p
    JOIN tiendas t ON p.tienda_id = t.id
    LEFT JOIN categorias c ON p.categoria_id = c.id
    WHERE p.slug = ? AND p.activo = 1 AND t.activa = 1
");
$stmt->execute([$slug]);
$producto = $stmt->fetch();

if (!$producto) {
    $tituloPagina = 'Producto no encontrado';
    require_once '../includes/header.php';
    echo '<div style="text-align: center; padding: 60px 20px;">';
    echo '<p style="font-size: 4rem;">🔍</p>';
    echo '<h2>Producto no encontrado</h2>';
    echo '<p style="color: #64748b;">El producto que buscas no existe o ha sido desactivado.</p>';
    echo '<a href="' . URL_BASE . '" style="display: inline-block; margin-top: 20px; padding: 12px 30px; background: #2563eb; color: white; border-radius: 25px;">Volver al inicio</a>';
    echo '</div>';
    require_once '../includes/footer.php';
    exit();
}

// Incrementar visitas
$stmt = $db->prepare("UPDATE productos SET visitas = visitas + 1 WHERE id = ?");
$stmt->execute([$producto['id']]);

$tituloPagina = $producto['nombre'];

// Obtener imágenes
$stmtImg = $db->prepare("SELECT * FROM imagenes_producto WHERE producto_id = ? ORDER BY es_principal DESC, orden ASC");
$stmtImg->execute([$producto['id']]);
$imagenes = $stmtImg->fetchAll();

// Productos relacionados (misma categoría o tienda)
$stmtRel = $db->prepare("
    SELECT p.*, 
           (SELECT ruta FROM imagenes_producto WHERE producto_id = p.id AND es_principal = 1 LIMIT 1) as imagen_principal
    FROM productos p
    WHERE p.tienda_id = ? AND p.id != ? AND p.activo = 1
    ORDER BY p.creado_en DESC
    LIMIT 4
");
$stmtRel->execute([$producto['tienda_id'], $producto['id']]);
$relacionados = $stmtRel->fetchAll();

require_once '../includes/header.php';
?>

<!-- Breadcrumb -->
<div style="margin-bottom: 20px; font-size: 0.9rem; color: #64748b;">
    <a href="<?php echo URL_BASE; ?>" style="color: #2563eb;">Inicio</a> › 
    <a href="<?php echo URL_BASE . 'tienda/' . h($producto['tienda_slug']); ?>" style="color: #2563eb;"><?php echo h($producto['nombre_tienda']); ?></a> › 
    <?php echo h($producto['nombre']); ?>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 40px;">
    
    <!-- Galería de imágenes -->
    <div>
        <?php if (!empty($imagenes)): ?>
            <!-- Imagen principal -->
            <div style="background: #f8fafc; border-radius: 8px; height: 400px; display: flex; align-items: center; justify-content: center; margin-bottom: 10px; overflow: hidden;">
                <img id="imagenPrincipal" src="<?php echo URL_BASE . 'uploads/' . h($imagenes[0]['ruta']); ?>" 
                     alt="<?php echo h($producto['nombre']); ?>" 
                     style="max-width: 100%; max-height: 100%; object-fit: contain;">
            </div>
            
            <!-- Miniaturas -->
            <?php if (count($imagenes) > 1): ?>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <?php foreach ($imagenes as $img): ?>
                        <img src="<?php echo URL_BASE . 'uploads/' . h($img['ruta']); ?>" 
                             alt="Miniatura" 
                             onclick="document.getElementById('imagenPrincipal').src = this.src"
                             style="width: 70px; height: 70px; object-fit: cover; border-radius: 6px; cursor: pointer; border: 2px solid transparent; transition: border-color 0.3s;"
                             onmouseover="this.style.borderColor='#2563eb'" 
                             onmouseout="this.style.borderColor='transparent'">
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div style="background: #f8fafc; border-radius: 8px; height: 400px; display: flex; align-items: center; justify-content: center; font-size: 5rem;">
                📦
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Información del producto -->
    <div>
        <h1 style="font-size: 1.8rem; margin-bottom: 10px;"><?php echo h($producto['nombre']); ?></h1>
        
        <?php if ($producto['categoria_nombre']): ?>
            <span style="background: #e2e8f0; padding: 4px 12px; border-radius: 15px; font-size: 0.85rem; color: #64748b;">
                📂 <?php echo h($producto['categoria_nombre']); ?>
            </span>
        <?php endif; ?>
        
        <?php if ($producto['estado'] !== 'nuevo'): ?>
            <span style="background: #fef3c7; padding: 4px 12px; border-radius: 15px; font-size: 0.85rem; color: #92400e; margin-left: 5px;">
                <?php echo ucfirst($producto['estado']); ?>
            </span>
        <?php endif; ?>
        
        <!-- Precio -->
        <div style="margin: 20px 0; padding: 20px; background: #f8fafc; border-radius: 8px;">
            <div style="font-size: 2rem; font-weight: 700; color: #2563eb;">
                <?php echo formatoPrecio($producto['precio'], $producto['moneda']); ?>
            </div>
            <?php if ($producto['precio_oferta']): ?>
                <div style="text-decoration: line-through; color: #94a3b8; font-size: 1.2rem;">
                    <?php echo formatoPrecio($producto['precio_oferta'], $producto['moneda']); ?>
                </div>
                <span style="background: #22c55e; color: white; padding: 2px 10px; border-radius: 12px; font-size: 0.85rem;">
                    ¡En oferta!
                </span>
            <?php endif; ?>
            
            <!-- Stock -->
            <div style="margin-top: 10px; font-size: 0.9rem;">
                <?php if ($producto['ilimitado']): ?>
                    <span style="color: #22c55e;">✅ Stock ilimitado</span>
                <?php elseif ($producto['stock'] > 0): ?>
                    <span style="color: #22c55e;">✅ <?php echo $producto['stock']; ?> disponibles</span>
                <?php else: ?>
                    <span style="color: #ef4444;">❌ Agotado</span>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Descripción -->
        <?php if (!empty($producto['descripcion'])): ?>
            <div style="margin-bottom: 20px;">
                <h3>📝 Descripción</h3>
                <p style="color: #334155; line-height: 1.8;"><?php echo nl2br(h($producto['descripcion'])); ?></p>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($producto['sku'])): ?>
            <p style="color: #64748b; font-size: 0.85rem;">SKU: <?php echo h($producto['sku']); ?></p>
        <?php endif; ?>
        
        <!-- Tienda -->
        <div style="margin-top: 20px; padding: 20px; background: #f8fafc; border-radius: 8px;">
            <h4 style="margin-bottom: 10px;">🏪 Vendido por:</h4>
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 50px; height: 50px; border-radius: 50%; background: #2563eb; color: white; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; overflow: hidden;">
                    <?php if (!empty($producto['tienda_logo'])): ?>
                        <img src="<?php echo URL_BASE . 'uploads/' . h($producto['tienda_logo']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    <?php else: ?>
                        🏪
                    <?php endif; ?>
                </div>
                <div>
                    <a href="<?php echo URL_BASE . 'tienda/' . h($producto['tienda_slug']); ?>" 
                       style="font-weight: 600; color: #2563eb;">
                        <?php echo h($producto['nombre_tienda']); ?>
                    </a>
                    <?php if (!empty($producto['tienda_telefono'])): ?>
                        <p style="font-size: 0.85rem; color: #64748b;">📞 <?php echo h($producto['tienda_telefono']); ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <a href="<?php echo URL_BASE . 'tienda/' . h($producto['tienda_slug']); ?>" 
               style="display: block; text-align: center; margin-top: 12px; padding: 10px; background: #2563eb; color: white; border-radius: 6px;">
                Ver tienda completa →
            </a>
        </div>
    </div>
</div>

<!-- Productos relacionados -->
<?php if (!empty($relacionados)): ?>
    <h2 class="seccion-titulo">📦 Más productos de <?php echo h($producto['nombre_tienda']); ?></h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; margin-bottom: 30px;">
        <?php foreach ($relacionados as $rel): ?>
            <a href="<?php echo URL_BASE . 'producto/' . h($rel['slug']); ?>" 
               style="background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); transition: transform 0.3s;"
               onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='none'">
                <div style="height: 180px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; font-size: 2rem;">
                    <?php if (!empty($rel['imagen_principal'])): ?>
                        <img src="<?php echo URL_BASE . 'uploads/' . h($rel['imagen_principal']); ?>" 
                             alt="<?php echo h($rel['nombre']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    <?php else: ?>
                        📦
                    <?php endif; ?>
                </div>
                <div style="padding: 12px;">
                    <h5><?php echo h($rel['nombre']); ?></h5>
                    <div style="font-weight: 700; color: #2563eb;"><?php echo formatoPrecio($rel['precio'], $rel['moneda']); ?></div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div style="text-align: center; margin-top: 20px;">
    <a href="<?php echo URL_BASE; ?>" style="display: inline-block; padding: 12px 30px; background: #64748b; color: white; border-radius: 25px;">
        ← Volver al Marketplace
    </a>
</div>

<?php require_once '../includes/footer.php'; ?>