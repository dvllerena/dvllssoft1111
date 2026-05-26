<?php
/**
 * Gestión de productos de la tienda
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

$tituloPagina = 'Productos';
$db = Conexion::obtenerInstancia()->getPDO();
$tienda = obtenerMiTienda();

if (!$tienda) {
    mensajeFlash('info', 'Primero debes configurar tu tienda.');
    redirigir(URL_BASE . 'panel/tienda.php?nuevo=1');
}

$accion = $_GET['accion'] ?? 'listar';
$id = $_GET['id'] ?? null;
$errores = [];

// Obtener categorías de la tienda para los select
$stmtCats = $db->prepare("SELECT id, nombre FROM categorias WHERE tienda_id = ? AND activa = 1 ORDER BY nombre");
$stmtCats->execute([$tienda['id']]);
$categoriasTienda = $stmtCats->fetchAll();

// ELIMINAR producto
if ($accion === 'eliminar' && $id) {
    $stmt = $db->prepare("SELECT * FROM productos WHERE id = ? AND tienda_id = ?");
    $stmt->execute([$id, $tienda['id']]);
    $productoEliminar = $stmt->fetch();
    
    if (!$productoEliminar) {
        mensajeFlash('error', 'Producto no encontrado.');
        redirigir(URL_BASE . 'panel/productos.php');
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['csrf_token'])) {
        if ($_POST['csrf_token'] === $_SESSION[CSRF_TOKEN_NAME]) {
            // Eliminar imágenes asociadas
            $stmt = $db->prepare("SELECT ruta FROM imagenes_producto WHERE producto_id = ?");
            $stmt->execute([$id]);
            $imagenes = $stmt->fetchAll();
            foreach ($imagenes as $img) {
                $rutaArchivo = RUTA_TMP . $img['ruta'];
                if (file_exists($rutaArchivo)) unlink($rutaArchivo);
            }
            
            $stmt = $db->prepare("DELETE FROM productos WHERE id = ? AND tienda_id = ?");
            $stmt->execute([$id, $tienda['id']]);
            mensajeFlash('success', 'Producto eliminado correctamente.');
        }
        redirigir(URL_BASE . 'panel/productos.php');
    }
}

// CREAR/EDITAR producto
if (in_array($accion, ['nuevo', 'editar'])) {
    $productoEditar = null;
    if ($accion === 'editar' && $id) {
        $stmt = $db->prepare("SELECT * FROM productos WHERE id = ? AND tienda_id = ?");
        $stmt->execute([$id, $tienda['id']]);
        $productoEditar = $stmt->fetch();
        if (!$productoEditar) {
            mensajeFlash('error', 'Producto no encontrado.');
            redirigir(URL_BASE . 'panel/productos.php');
        }
        
        // Obtener imágenes existentes
        $stmtImg = $db->prepare("SELECT * FROM imagenes_producto WHERE producto_id = ? ORDER BY orden ASC");
        $stmtImg->execute([$id]);
        $imagenesExistentes = $stmtImg->fetchAll();
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION[CSRF_TOKEN_NAME]) {
            $errores[] = 'Token de seguridad inválido.';
        }
        
        $nombre = trim($_POST['nombre'] ?? '');
        $descripcionCorta = trim($_POST['descripcion_corta'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $precio = floatval($_POST['precio'] ?? 0);
        $precioOferta = !empty($_POST['precio_oferta']) ? floatval($_POST['precio_oferta']) : null;
        $moneda = $_POST['moneda'] ?? 'CUP';
        $stock = intval($_POST['stock'] ?? 0);
        $ilimitado = isset($_POST['ilimitado']) ? 1 : 0;
        $sku = trim($_POST['sku'] ?? '');
        $estado = $_POST['estado'] ?? 'nuevo';
        $categoriaId = !empty($_POST['categoria_id']) ? intval($_POST['categoria_id']) : null;
        $destacado = isset($_POST['destacado']) ? 1 : 0;
        
        // Validaciones
        if (empty($nombre)) $errores[] = 'El nombre del producto es obligatorio.';
        if ($precio <= 0) $errores[] = 'El precio debe ser mayor que 0.';
        if (!in_array($moneda, ['CUP', 'USD', 'MLC', 'EUR'])) $moneda = 'CUP';
        
        // Generar slug
        $slug = slugify($nombre);
        if ($accion === 'nueva') {
            $stmt = $db->prepare("SELECT id FROM productos WHERE slug = ? AND tienda_id = ?");
            $stmt->execute([$slug, $tienda['id']]);
        } else {
            $stmt = $db->prepare("SELECT id FROM productos WHERE slug = ? AND tienda_id = ? AND id != ?");
            $stmt->execute([$slug, $tienda['id'], $id]);
        }
        if ($stmt->fetch()) $slug .= '-' . rand(100, 999);
        
        if (empty($errores)) {
            try {
                if ($accion === 'nuevo') {
                    $stmt = $db->prepare("
                        INSERT INTO productos (tienda_id, categoria_id, nombre, slug, descripcion_corta, 
                            descripcion, precio, precio_oferta, moneda, stock, ilimitado, sku, estado, destacado)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $tienda['id'], $categoriaId, $nombre, $slug, $descripcionCorta,
                        $descripcion, $precio, $precioOferta, $moneda, $stock, $ilimitado, $sku, $estado, $destacado
                    ]);
                    $productoId = $db->lastInsertId();
                } else {
                    $stmt = $db->prepare("
                        UPDATE productos SET categoria_id = ?, nombre = ?, slug = ?, descripcion_corta = ?,
                            descripcion = ?, precio = ?, precio_oferta = ?, moneda = ?, stock = ?, 
                            ilimitado = ?, sku = ?, estado = ?, destacado = ?
                        WHERE id = ?
                    ");
                    $stmt->execute([
                        $categoriaId, $nombre, $slug, $descripcionCorta, $descripcion,
                        $precio, $precioOferta, $moneda, $stock, $ilimitado, $sku, $estado, $destacado, $id
                    ]);
                    $productoId = $id;
                }
                
                // Procesar imágenes nuevas
                if (isset($_FILES['imagenes'])) {
                    foreach ($_FILES['imagenes']['tmp_name'] as $key => $tmpName) {
                        if ($_FILES['imagenes']['error'][$key] === UPLOAD_ERR_OK) {
                            $archivo = [
                                'name' => $_FILES['imagenes']['name'][$key],
                                'tmp_name' => $tmpName,
                                'size' => $_FILES['imagenes']['size'][$key],
                                'error' => $_FILES['imagenes']['error'][$key]
                            ];
                            $resultado = subirImagen($archivo, 'producto');
                            if (isset($resultado['success'])) {
                                // Verificar si es la primera imagen (principal)
                                $stmtCount = $db->prepare("SELECT COUNT(*) FROM imagenes_producto WHERE producto_id = ?");
                                $stmtCount->execute([$productoId]);
                                $esPrincipal = ($stmtCount->fetchColumn() == 0) ? 1 : 0;
                                
                                $stmtImg = $db->prepare("
                                    INSERT INTO imagenes_producto (producto_id, ruta, es_principal, orden)
                                    VALUES (?, ?, ?, ?)
                                ");
                                $stmtImg->execute([$productoId, $resultado['archivo'], $esPrincipal, $key]);
                            }
                        }
                    }
                }
                
                // Establecer imagen principal
                if (isset($_POST['imagen_principal']) && $accion === 'editar') {
                    $db->prepare("UPDATE imagenes_producto SET es_principal = 0 WHERE producto_id = ?")->execute([$productoId]);
                    $stmt = $db->prepare("UPDATE imagenes_producto SET es_principal = 1 WHERE id = ? AND producto_id = ?");
                    $stmt->execute([intval($_POST['imagen_principal']), $productoId]);
                }
                
                // Eliminar imágenes marcadas
                if (isset($_POST['eliminar_imagenes']) && is_array($_POST['eliminar_imagenes'])) {
                    foreach ($_POST['eliminar_imagenes'] as $imgId) {
                        $stmt = $db->prepare("SELECT ruta FROM imagenes_producto WHERE id = ? AND producto_id = ?");
                        $stmt->execute([$imgId, $productoId]);
                        $img = $stmt->fetch();
                        if ($img) {
                            $rutaArchivo = RUTA_TMP . $img['ruta'];
                            if (file_exists($rutaArchivo)) unlink($rutaArchivo);
                            $db->prepare("DELETE FROM imagenes_producto WHERE id = ?")->execute([$imgId]);
                        }
                    }
                }
                
                mensajeFlash('success', $accion === 'nuevo' ? 'Producto creado correctamente.' : 'Producto actualizado correctamente.');
                redirigir(URL_BASE . 'panel/productos.php');
                
            } catch (PDOException $e) {
                $errores[] = 'Error al guardar: ' . $e->getMessage();
            }
        }
    }
}

// Listar productos
$pagina = isset($_GET['pagina']) ? max(1, intval($_GET['pagina'])) : 1;
$porPagina = 12;
$offset = ($pagina - 1) * $porPagina;

$stmtTotal = $db->prepare("SELECT COUNT(*) FROM productos WHERE tienda_id = ?");
$stmtTotal->execute([$tienda['id']]);
$totalProductos = $stmtTotal->fetchColumn();
$totalPaginas = ceil($totalProductos / $porPagina);

$stmt = $db->prepare("
    SELECT p.*, c.nombre as categoria_nombre,
           (SELECT ruta FROM imagenes_producto WHERE producto_id = p.id AND es_principal = 1 LIMIT 1) as imagen_principal
    FROM productos p
    LEFT JOIN categorias c ON p.categoria_id = c.id
    WHERE p.tienda_id = ?
    ORDER BY p.creado_en DESC
    LIMIT ? OFFSET ?
");
$stmt->execute([$tienda['id'], $porPagina, $offset]);
$productos = $stmt->fetchAll();

require_once '../includes/header.php';
?>

<div class="panel-layout">
    <aside class="panel-sidebar">
        <h3>📊 Panel</h3>
        <ul class="panel-menu">
            <li><a href="index.php">📋 Dashboard</a></li>
            <li><a href="tienda.php">🏪 Mi Tienda</a></li>
            <li><a href="categorias.php">📂 Categorías</a></li>
            <li><a href="productos.php" class="activo">📦 Productos</a></li>
            <li><a href="configuracion.php">⚙️ Configuración</a></li>
            <li><a href="renovar.php">💳 Renovar Plan</a></li>
            <li><a href="../auth/logout.php" style="color: #ef4444;">🚪 Salir</a></li>
        </ul>
    </aside>
    
    <div class="panel-content">
        <?php if (in_array($accion, ['nuevo', 'editar'])): ?>
            <!-- Formulario crear/editar producto -->
            <h2><?php echo $accion === 'nuevo' ? '📦 Nuevo Producto' : '✏️ Editar Producto'; ?></h2>
            
            <?php if (!empty($errores)): ?>
                <div style="background: #FFEBEE; border-left: 4px solid #F44336; padding: 15px; margin-bottom: 20px; border-radius: 4px;">
                    <?php foreach ($errores as $error): ?>
                        <p style="color: #c62828;">❌ <?php echo h($error); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" enctype="multipart/form-data" novalidate>
                <input type="hidden" name="csrf_token" value="<?php echo generarCSRF(); ?>">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div>
                        <div class="form-grupo">
                            <label for="nombre">Nombre del producto *</label>
                            <input type="text" id="nombre" name="nombre" 
                                   value="<?php echo h($productoEditar['nombre'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-grupo">
                            <label for="descripcion_corta">Descripción corta</label>
                            <input type="text" id="descripcion_corta" name="descripcion_corta" maxlength="300"
                                   value="<?php echo h($productoEditar['descripcion_corta'] ?? ''); ?>"
                                   placeholder="Breve descripción (máx 300 caracteres)">
                        </div>
                        
                        <div class="form-grupo">
                            <label for="descripcion">Descripción completa</label>
                            <textarea id="descripcion" name="descripcion" rows="5"><?php echo h($productoEditar['descripcion'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="form-grupo">
                            <label for="categoria_id">Categoría</label>
                            <select id="categoria_id" name="categoria_id">
                                <option value="">Sin categoría</option>
                                <?php foreach ($categoriasTienda as $cat): ?>
                                    <?php $sel = (isset($productoEditar['categoria_id']) && $productoEditar['categoria_id'] == $cat['id']) ? 'selected' : ''; ?>
                                    <option value="<?php echo $cat['id']; ?>" <?php echo $sel; ?>><?php echo h($cat['nombre']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <div class="form-grupo">
                                <label for="precio">Precio *</label>
                                <input type="number" id="precio" name="precio" step="0.01" min="0"
                                       value="<?php echo $productoEditar['precio'] ?? ''; ?>" required>
                            </div>
                            
                            <div class="form-grupo">
                                <label for="precio_oferta">Precio de oferta</label>
                                <input type="number" id="precio_oferta" name="precio_oferta" step="0.01" min="0"
                                       value="<?php echo $productoEditar['precio_oferta'] ?? ''; ?>">
                            </div>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <div class="form-grupo">
                                <label for="moneda">Moneda</label>
                                <select id="moneda" name="moneda">
                                    <?php 
                                    $monedas = ['CUP' => 'CUP ($)', 'USD' => 'USD (US$)', 'MLC' => 'MLC', 'EUR' => 'EUR (€)'];
                                    foreach ($monedas as $val => $label):
                                        $sel = (isset($productoEditar['moneda']) && $productoEditar['moneda'] === $val) ? 'selected' : '';
                                        echo "<option value=\"$val\" $sel>$label</option>";
                                    endforeach;
                                    ?>
                                </select>
                            </div>
                            
                            <div class="form-grupo">
                                <label for="estado">Estado</label>
                                <select id="estado" name="estado">
                                    <option value="nuevo" <?php echo (isset($productoEditar['estado']) && $productoEditar['estado'] === 'nuevo') ? 'selected' : ''; ?>>Nuevo</option>
                                    <option value="usado" <?php echo (isset($productoEditar['estado']) && $productoEditar['estado'] === 'usado') ? 'selected' : ''; ?>>Usado</option>
                                    <option value="reacondicionado" <?php echo (isset($productoEditar['estado']) && $productoEditar['estado'] === 'reacondicionado') ? 'selected' : ''; ?>>Reacondicionado</option>
                                </select>
                            </div>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <div class="form-grupo">
                                <label for="stock">Stock</label>
                                <input type="number" id="stock" name="stock" min="0" 
                                       value="<?php echo $productoEditar['stock'] ?? 0; ?>"
                                       <?php echo (isset($productoEditar['ilimitado']) && $productoEditar['ilimitado']) ? 'disabled' : ''; ?>>
                            </div>
                            
                            <div class="form-grupo">
                                <label for="sku">SKU / Código</label>
                                <input type="text" id="sku" name="sku" 
                                       value="<?php echo h($productoEditar['sku'] ?? ''); ?>">
                            </div>
                        </div>
                        
                        <div class="form-grupo">
                            <label>
                                <input type="checkbox" name="ilimitado" value="1" id="ilimitado"
                                       <?php echo (isset($productoEditar['ilimitado']) && $productoEditar['ilimitado']) ? 'checked' : ''; ?>
                                       onchange="document.getElementById('stock').disabled = this.checked">
                                Stock ilimitado
                            </label>
                        </div>
                        
                        <div class="form-grupo">
                            <label>
                                <input type="checkbox" name="destacado" value="1"
                                       <?php echo (isset($productoEditar['destacado']) && $productoEditar['destacado']) ? 'checked' : ''; ?>>
                                Producto destacado
                            </label>
                        </div>
                    </div>
                </div>
                
                <!-- Imágenes -->
                <h3 style="margin: 25px 0 15px; border-top: 1px solid #e2e8f0; padding-top: 20px;">🖼️ Imágenes del producto</h3>
                
                <?php if ($accion === 'editar' && !empty($imagenesExistentes)): ?>
                    <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 15px;">
                        <?php foreach ($imagenesExistentes as $img): ?>
                            <div style="position: relative; width: 120px;">
                                <img src="<?php echo URL_BASE . 'uploads/' . h($img['ruta']); ?>" 
                                     style="width: 120px; height: 120px; object-fit: cover; border-radius: 8px;">
                                <div style="position: absolute; top: 5px; left: 5px;">
                                    <input type="radio" name="imagen_principal" value="<?php echo $img['id']; ?>" 
                                           <?php echo $img['es_principal'] ? 'checked' : ''; ?> title="Principal">
                                </div>
                                <div style="position: absolute; top: 5px; right: 5px;">
                                    <input type="checkbox" name="eliminar_imagenes[]" value="<?php echo $img['id']; ?>" title="Eliminar">
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 10px;">
                        ⬤ Selecciona la imagen principal | ☐ Marca para eliminar
                    </p>
                <?php endif; ?>
                
                <div class="form-grupo">
                    <label for="imagenes">Agregar imágenes</label>
                    <input type="file" id="imagenes" name="imagenes[]" accept="image/*" multiple>
                    <small style="color: #64748b;">Puedes seleccionar varias imágenes. Máximo 5MB por archivo.</small>
                </div>
                
                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button type="submit" class="btn-submit" style="flex: 1;">
                        <?php echo $accion === 'nuevo' ? '📦 Crear Producto' : '💾 Guardar Cambios'; ?>
                    </button>
                    <a href="productos.php" class="btn-submit" style="flex: 1; background: #64748b; text-align: center;">Cancelar</a>
                </div>
            </form>
            
        <?php elseif ($accion === 'eliminar' && $id): ?>
            <!-- Confirmar eliminación -->
            <h2>🗑️ Eliminar Producto</h2>
            <p style="margin: 20px 0;">¿Estás seguro de que deseas eliminar "<strong><?php echo h($productoEliminar['nombre']); ?></strong>"?</p>
            
            <form method="POST" action="">
                <input type="hidden" name="csrf_token" value="<?php echo generarCSRF(); ?>">
                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn-submit" style="flex: 1; background: #ef4444;">🗑️ Sí, Eliminar</button>
                    <a href="productos.php" class="btn-submit" style="flex: 1; background: #64748b; text-align: center;">Cancelar</a>
                </div>
            </form>
            
        <?php else: ?>
            <!-- Listado de productos -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2>📦 Mis Productos (<?php echo $totalProductos; ?>)</h2>
                <a href="?accion=nuevo" class="btn-submit" style="width: auto; padding: 10px 20px;">➕ Nuevo Producto</a>
            </div>
            
            <?php if (empty($productos)): ?>
                <div style="text-align: center; padding: 40px;">
                    <p style="font-size: 3rem;">📦</p>
                    <h3>No tienes productos</h3>
                    <p style="color: #64748b;">Agrega tu primer producto para que aparezca en tu tienda.</p>
                    <a href="?accion=nuevo" class="btn-submit" style="display: inline-block; margin-top: 15px; width: auto; padding: 12px 30px;">Agregar Producto</a>
                </div>
            <?php else: ?>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px;">
                    <?php foreach ($productos as $prod): ?>
                        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; transition: transform 0.3s;"
                             onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='none'">
                            <div style="height: 180px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                                <?php if (!empty($prod['imagen_principal'])): ?>
                                    <img src="<?php echo URL_BASE . 'uploads/' . h($prod['imagen_principal']); ?>" 
                                         alt="<?php echo h($prod['nombre']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                <?php else: ?>
                                    📦
                                <?php endif; ?>
                            </div>
                            <div style="padding: 15px;">
                                <h4 style="margin-bottom: 5px;"><?php echo h($prod['nombre']); ?></h4>
                                <?php if ($prod['categoria_nombre']): ?>
                                    <span style="font-size: 0.75rem; background: #e2e8f0; padding: 2px 8px; border-radius: 12px; color: #64748b;">
                                        <?php echo h($prod['categoria_nombre']); ?>
                                    </span>
                                <?php endif; ?>
                                <div style="font-weight: 700; font-size: 1.1rem; color: #2563eb; margin: 8px 0;">
                                    <?php echo formatoPrecio($prod['precio'], $prod['moneda']); ?>
                                    <?php if ($prod['precio_oferta']): ?>
                                        <span style="text-decoration: line-through; color: #94a3b8; font-size: 0.9rem; margin-left: 5px;">
                                            <?php echo formatoPrecio($prod['precio_oferta'], $prod['moneda']); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div style="font-size: 0.85rem; color: #64748b;">
                                    <?php echo $prod['ilimitado'] ? 'Stock: Ilimitado' : 'Stock: ' . $prod['stock']; ?>
                                    <?php echo $prod['destacado'] ? ' | ⭐ Destacado' : ''; ?>
                                </div>
                                <div style="display: flex; gap: 5px; margin-top: 10px;">
                                    <a href="?accion=editar&id=<?php echo $prod['id']; ?>" 
                                       style="flex: 1; text-align: center; padding: 8px; background: #2563eb; color: white; border-radius: 6px; font-size: 0.85rem;">✏️</a>
                                    <a href="?accion=eliminar&id=<?php echo $prod['id']; ?>" 
                                       style="flex: 1; text-align: center; padding: 8px; background: #ef4444; color: white; border-radius: 6px; font-size: 0.85rem;">🗑️</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Paginación -->
                <?php if ($totalPaginas > 1): ?>
                    <div style="display: flex; justify-content: center; gap: 5px; margin-top: 25px;">
                        <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                            <a href="?pagina=<?php echo $i; ?>" 
                               style="padding: 8px 14px; border-radius: 6px; <?php echo $i === $pagina ? 'background: #2563eb; color: white;' : 'background: #e2e8f0;'; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>