<?php
/**
 * Gestión de categorías de la tienda
 */
define('INICIADO', true);
require_once '../config.php';
require_once '../includes/conexion.php';
require_once '../includes/funciones.php';
require_once '../includes/sesion.php';
require_once '../includes/mensajes.php';

// Verificar acceso
if (!estaLogueado() || (!esVendedor() && !esAdmin())) {
    mensajeFlash('error', 'Acceso no autorizado.');
    redirigir(URL_BASE . 'auth/login.php');
}

$tituloPagina = 'Categorías';
$db = Conexion::obtenerInstancia()->getPDO();
$tienda = obtenerMiTienda();

if (!$tienda) {
    mensajeFlash('info', 'Primero debes configurar tu tienda.');
    redirigir(URL_BASE . 'panel/tienda.php?nuevo=1');
}

$accion = $_GET['accion'] ?? 'listar';
$id = $_GET['id'] ?? null;
$errores = [];

// ELIMINAR categoría
if ($accion === 'eliminar' && $id) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['csrf_token'])) {
        if ($_POST['csrf_token'] === $_SESSION[CSRF_TOKEN_NAME]) {
            $stmt = $db->prepare("DELETE FROM categorias WHERE id = ? AND tienda_id = ?");
            $stmt->execute([$id, $tienda['id']]);
            mensajeFlash('success', 'Categoría eliminada correctamente.');
        }
        redirigir(URL_BASE . 'panel/categorias.php');
    }
}

// CREAR/EDITAR categoría
if (in_array($accion, ['nueva', 'editar'])) {
    $categoriaEditar = null;
    if ($accion === 'editar' && $id) {
        $stmt = $db->prepare("SELECT * FROM categorias WHERE id = ? AND tienda_id = ?");
        $stmt->execute([$id, $tienda['id']]);
        $categoriaEditar = $stmt->fetch();
        if (!$categoriaEditar) {
            mensajeFlash('error', 'Categoría no encontrada.');
            redirigir(URL_BASE . 'panel/categorias.php');
        }
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION[CSRF_TOKEN_NAME]) {
            $errores[] = 'Token de seguridad inválido.';
        }
        
        $nombre = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        
        if (empty($nombre)) $errores[] = 'El nombre es obligatorio.';
        
        $slug = slugify($nombre);
        
        // Verificar slug duplicado
        if ($accion === 'nueva') {
            $stmt = $db->prepare("SELECT id FROM categorias WHERE slug = ? AND tienda_id = ?");
            $stmt->execute([$slug, $tienda['id']]);
        } else {
            $stmt = $db->prepare("SELECT id FROM categorias WHERE slug = ? AND tienda_id = ? AND id != ?");
            $stmt->execute([$slug, $tienda['id'], $id]);
        }
        if ($stmt->fetch()) $slug .= '-' . rand(100, 999);
        
        if (empty($errores)) {
            if ($accion === 'nueva') {
                $stmt = $db->prepare("INSERT INTO categorias (tienda_id, nombre, slug, descripcion) VALUES (?, ?, ?, ?)");
                $stmt->execute([$tienda['id'], $nombre, $slug, $descripcion]);
                mensajeFlash('success', 'Categoría creada correctamente.');
            } else {
                $stmt = $db->prepare("UPDATE categorias SET nombre = ?, slug = ?, descripcion = ? WHERE id = ?");
                $stmt->execute([$nombre, $slug, $descripcion, $id]);
                mensajeFlash('success', 'Categoría actualizada correctamente.');
            }
            redirigir(URL_BASE . 'panel/categorias.php');
        }
    }
}

// Listar categorías
$stmt = $db->prepare("
    SELECT c.*, 
           (SELECT COUNT(*) FROM productos WHERE categoria_id = c.id AND activo = 1) as total_productos
    FROM categorias c
    WHERE c.tienda_id = ?
    ORDER BY c.nombre ASC
");
$stmt->execute([$tienda['id']]);
$categorias = $stmt->fetchAll();

require_once '../includes/header.php';
?>

<div class="panel-layout">
    <aside class="panel-sidebar">
        <h3>📊 Panel</h3>
        <ul class="panel-menu">
            <li><a href="index.php">📋 Dashboard</a></li>
            <li><a href="tienda.php">🏪 Mi Tienda</a></li>
            <li><a href="categorias.php" class="activo">📂 Categorías</a></li>
            <li><a href="productos.php">📦 Productos</a></li>
            <li><a href="configuracion.php">⚙️ Configuración</a></li>
            <li><a href="renovar.php">💳 Renovar Plan</a></li>
            <li><a href="../auth/logout.php" style="color: #ef4444;">🚪 Salir</a></li>
        </ul>
    </aside>
    
    <div class="panel-content">
        <?php if (in_array($accion, ['nueva', 'editar'])): ?>
            <!-- Formulario crear/editar -->
            <h2><?php echo $accion === 'nueva' ? '📂 Nueva Categoría' : '✏️ Editar Categoría'; ?></h2>
            
            <?php if (!empty($errores)): ?>
                <div style="background: #FFEBEE; border-left: 4px solid #F44336; padding: 15px; margin-bottom: 20px; border-radius: 4px;">
                    <?php foreach ($errores as $error): ?>
                        <p style="color: #c62828;">❌ <?php echo h($error); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <input type="hidden" name="csrf_token" value="<?php echo generarCSRF(); ?>">
                
                <div class="form-grupo">
                    <label for="nombre">Nombre de la categoría *</label>
                    <input type="text" id="nombre" name="nombre" 
                           value="<?php echo h($categoriaEditar['nombre'] ?? ''); ?>" required>
                </div>
                
                <div class="form-grupo">
                    <label for="descripcion">Descripción</label>
                    <textarea id="descripcion" name="descripcion" rows="3"><?php echo h($categoriaEditar['descripcion'] ?? ''); ?></textarea>
                </div>
                
                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn-submit" style="flex: 1;">
                        <?php echo $accion === 'nueva' ? '📂 Crear Categoría' : '💾 Guardar Cambios'; ?>
                    </button>
                    <a href="categorias.php" class="btn-submit" style="flex: 1; background: #64748b; text-align: center;">Cancelar</a>
                </div>
            </form>
            
        <?php elseif ($accion === 'eliminar' && $id): ?>
            <!-- Confirmar eliminación -->
            <h2>🗑️ Eliminar Categoría</h2>
            <p style="margin: 20px 0;">¿Estás seguro de que deseas eliminar esta categoría? Los productos asociados quedarán sin categoría.</p>
            
            <form method="POST" action="">
                <input type="hidden" name="csrf_token" value="<?php echo generarCSRF(); ?>">
                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn-submit" style="flex: 1; background: #ef4444;">🗑️ Sí, Eliminar</button>
                    <a href="categorias.php" class="btn-submit" style="flex: 1; background: #64748b; text-align: center;">Cancelar</a>
                </div>
            </form>
            
        <?php else: ?>
            <!-- Listado de categorías -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2>📂 Mis Categorías</h2>
                <a href="?accion=nueva" class="btn-submit" style="width: auto; padding: 10px 20px;">➕ Nueva Categoría</a>
            </div>
            
            <?php if (empty($categorias)): ?>
                <div style="text-align: center; padding: 40px;">
                    <p style="font-size: 3rem;">📂</p>
                    <h3>No tienes categorías</h3>
                    <p style="color: #64748b;">Crea categorías para organizar tus productos.</p>
                    <a href="?accion=nueva" class="btn-submit" style="display: inline-block; margin-top: 15px; width: auto; padding: 12px 30px;">Crear Primera Categoría</a>
                </div>
            <?php else: ?>
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                                <th style="padding: 12px; text-align: left;">Nombre</th>
                                <th style="padding: 12px; text-align: left;">Slug</th>
                                <th style="padding: 12px; text-align: center;">Productos</th>
                                <th style="padding: 12px; text-align: right;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categorias as $cat): ?>
                                <tr style="border-bottom: 1px solid #e2e8f0;">
                                    <td style="padding: 12px;"><?php echo h($cat['nombre']); ?></td>
                                    <td style="padding: 12px; color: #64748b;"><?php echo h($cat['slug']); ?></td>
                                    <td style="padding: 12px; text-align: center;"><?php echo $cat['total_productos']; ?></td>
                                    <td style="padding: 12px; text-align: right;">
                                        <a href="?accion=editar&id=<?php echo $cat['id']; ?>" 
                                           style="color: #2563eb; margin-right: 10px;">✏️ Editar</a>
                                        <a href="?accion=eliminar&id=<?php echo $cat['id']; ?>" 
                                           style="color: #ef4444;">🗑️ Eliminar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>