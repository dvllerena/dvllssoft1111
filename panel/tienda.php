<?php
/**
 * Configuración de la tienda del vendedor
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

$tituloPagina = 'Mi Tienda';
$db = Conexion::obtenerInstancia()->getPDO();
$errores = [];
$exito = false;

// Obtener tienda existente
$tienda = obtenerMiTienda();
$esNueva = isset($_GET['nuevo']) || !$tienda;

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Verificar CSRF
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION[CSRF_TOKEN_NAME]) {
        $errores[] = 'Token de seguridad inválido.';
    }
    
    $nombreTienda = trim($_POST['nombre_tienda'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $whatsapp = trim($_POST['whatsapp'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');
    $ciudad = trim($_POST['ciudad'] ?? '');
    $provincia = trim($_POST['provincia'] ?? '');
    $emailContacto = trim($_POST['email_contacto'] ?? '');
    $horario = trim($_POST['horario'] ?? '');
    $metodosPago = trim($_POST['metodos_pago'] ?? '');
    $politicaEnvio = trim($_POST['politica_envio'] ?? '');
    
    // Validaciones
    if (empty($nombreTienda)) {
        $errores[] = 'El nombre de la tienda es obligatorio.';
    }
    
    if (strlen($nombreTienda) < 3) {
        $errores[] = 'El nombre de la tienda debe tener al menos 3 caracteres.';
    }
    
    // Generar slug único
    $slug = slugify($nombreTienda);
    
    // Verificar slug duplicado (excluyendo tienda actual)
    if ($tienda) {
        $stmt = $db->prepare("SELECT id FROM tiendas WHERE slug = ? AND id != ? LIMIT 1");
        $stmt->execute([$slug, $tienda['id']]);
    } else {
        $stmt = $db->prepare("SELECT id FROM tiendas WHERE slug = ? LIMIT 1");
        $stmt->execute([$slug]);
    }
    
    if ($stmt->fetch()) {
        $slug .= '-' . rand(100, 999);
    }
    
    // Procesar logo
    $logoNombre = $tienda['logo'] ?? null;
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $resultadoLogo = subirImagen($_FILES['logo'], 'logo_tienda');
        if (isset($resultadoLogo['success'])) {
            $logoNombre = $resultadoLogo['archivo'];
        } else {
            $errores[] = $resultadoLogo['error'];
        }
    }
    
    // Procesar banner
    $bannerNombre = $tienda['banner'] ?? null;
    if (isset($_FILES['banner']) && $_FILES['banner']['error'] === UPLOAD_ERR_OK) {
        $resultadoBanner = subirImagen($_FILES['banner'], 'banner_tienda');
        if (isset($resultadoBanner['success'])) {
            $bannerNombre = $resultadoBanner['archivo'];
        } else {
            $errores[] = $resultadoBanner['error'];
        }
    }
    
    // Guardar en base de datos
    if (empty($errores)) {
        try {
            if ($tienda) {
                // Actualizar tienda existente
                $stmt = $db->prepare("
                    UPDATE tiendas SET 
                        nombre_tienda = ?, slug = ?, descripcion = ?, logo = ?, banner = ?,
                        telefono = ?, whatsapp = ?, direccion = ?, ciudad = ?, provincia = ?,
                        email_contacto = ?, horario = ?, metodos_pago = ?, politica_envio = ?
                    WHERE id = ?
                ");
                $stmt->execute([
                    $nombreTienda, $slug, $descripcion, $logoNombre, $bannerNombre,
                    $telefono, $whatsapp, $direccion, $ciudad, $provincia,
                    $emailContacto, $horario, $metodosPago, $politicaEnvio,
                    $tienda['id']
                ]);
                mensajeFlash('success', '¡Tienda actualizada correctamente!');
            } else {
                // Crear nueva tienda con plan
                $plan_id = $_SESSION['plan_seleccionado'] ?? 1;
                $plan = obtenerPlan($plan_id);
                $fecha_vencimiento = date('Y-m-d H:i:s', strtotime("+{$plan['duracion_meses']} months"));
                
                $stmt = $db->prepare("
                    INSERT INTO tiendas (usuario_id, nombre_tienda, slug, descripcion, logo, banner,
                        telefono, whatsapp, direccion, ciudad, provincia, email_contacto,
                        horario, metodos_pago, politica_envio, plan_id, fecha_inicio_plan, fecha_vencimiento_plan, estado_suscripcion)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?, 'activo')
                ");
                $stmt->execute([
                    $_SESSION['usuario_id'], $nombreTienda, $slug, $descripcion, $logoNombre, $bannerNombre,
                    $telefono, $whatsapp, $direccion, $ciudad, $provincia, $emailContacto,
                    $horario, $metodosPago, $politicaEnvio, $plan_id, $fecha_vencimiento
                ]);
                
                // Limpiar plan de sesión
                unset($_SESSION['plan_seleccionado']);
                
                mensajeFlash('success', '¡Tienda creada exitosamente! Tu plan "' . h($plan['nombre']) . '" vence el ' . date('d/m/Y', strtotime($fecha_vencimiento)) . '.');
            }
            
            redirigir(URL_BASE . 'panel/');
            
        } catch (PDOException $e) {
            $errores[] = 'Error al guardar la tienda. Intenta de nuevo.';
        }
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
            <li><a href="tienda.php" class="activo">🏪 Mi Tienda</a></li>
            <li><a href="categorias.php">📂 Categorías</a></li>
            <li><a href="productos.php">📦 Productos</a></li>
            <li><a href="configuracion.php">⚙️ Configuración</a></li>
            <li><a href="renovar.php">💳 Renovar Plan</a></li>
            <li><a href="../auth/logout.php" style="color: #ef4444;">🚪 Salir</a></li>
        </ul>
    </aside>
    
    <!-- Contenido -->
    <div class="panel-content">
        <h2><?php echo $esNueva ? '🏪 Crear Mi Tienda' : '🏪 Configurar Mi Tienda'; ?></h2>
        
        <?php if (!empty($errores)): ?>
            <div style="background: #FFEBEE; border-left: 4px solid #F44336; padding: 15px; margin-bottom: 20px; border-radius: 4px;">
                <?php foreach ($errores as $error): ?>
                    <p style="color: #c62828; margin: 5px 0;">❌ <?php echo h($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="" enctype="multipart/form-data" novalidate>
            <input type="hidden" name="csrf_token" value="<?php echo generarCSRF(); ?>">
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <!-- Columna izquierda -->
                <div>
                    <div class="form-grupo">
                        <label for="nombre_tienda">Nombre de la tienda *</label>
                        <input type="text" id="nombre_tienda" name="nombre_tienda" 
                               value="<?php echo h($tienda['nombre_tienda'] ?? ''); ?>" required
                               placeholder="Ej: El Rincón del Café">
                    </div>
                    
                    <div class="form-grupo">
                        <label for="descripcion">Descripción de la tienda</label>
                        <textarea id="descripcion" name="descripcion" rows="4" 
                                  placeholder="Describe tu negocio..."><?php echo h($tienda['descripcion'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-grupo">
                        <label for="telefono">Teléfono de contacto</label>
                        <input type="tel" id="telefono" name="telefono" 
                               value="<?php echo h($tienda['telefono'] ?? ''); ?>"
                               placeholder="+53 5XXXXXXX">
                    </div>
                    
                    <div class="form-grupo">
                        <label for="whatsapp">WhatsApp</label>
                        <input type="tel" id="whatsapp" name="whatsapp" 
                               value="<?php echo h($tienda['whatsapp'] ?? ''); ?>"
                               placeholder="+53 5XXXXXXX">
                    </div>
                    
                    <div class="form-grupo">
                        <label for="email_contacto">Email de contacto</label>
                        <input type="email" id="email_contacto" name="email_contacto" 
                               value="<?php echo h($tienda['email_contacto'] ?? ''); ?>"
                               placeholder="tutienda@nauta.cu">
                    </div>
                </div>
                
                <!-- Columna derecha -->
                <div>
                    <div class="form-grupo">
                        <label for="direccion">Dirección</label>
                        <input type="text" id="direccion" name="direccion" 
                               value="<?php echo h($tienda['direccion'] ?? ''); ?>"
                               placeholder="Calle, número, entre calles...">
                    </div>
                    
                    <div class="form-grupo">
                        <label for="ciudad">Ciudad</label>
                        <input type="text" id="ciudad" name="ciudad" 
                               value="<?php echo h($tienda['ciudad'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-grupo">
                        <label for="provincia">Provincia</label>
                        <select id="provincia" name="provincia">
                            <option value="">Seleccionar provincia...</option>
                            <?php
                            $provincias = [
                                'Pinar del Río', 'Artemisa', 'La Habana', 'Mayabeque', 'Matanzas',
                                'Villa Clara', 'Cienfuegos', 'Sancti Spíritus', 'Ciego de Ávila',
                                'Camagüey', 'Las Tunas', 'Holguín', 'Granma', 'Santiago de Cuba',
                                'Guantánamo', 'Isla de la Juventud'
                            ];
                            foreach ($provincias as $prov):
                                $selected = (isset($tienda['provincia']) && $tienda['provincia'] === $prov) ? 'selected' : '';
                                echo "<option value=\"$prov\" $selected>$prov</option>";
                            endforeach;
                            ?>
                        </select>
                    </div>
                    
                    <div class="form-grupo">
                        <label for="logo">Logo de la tienda</label>
                        <?php if (!empty($tienda['logo'])): ?>
                            <div style="margin-bottom: 10px;">
                                <img src="<?php echo URL_BASE . 'uploads/' . h($tienda['logo']); ?>" 
                                     alt="Logo actual" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">
                                <p style="font-size: 0.8rem; color: #64748b;">Logo actual</p>
                            </div>
                        <?php endif; ?>
                        <input type="file" id="logo" name="logo" accept="image/*">
                        <small style="color: #64748b;">Tamaño máximo: 5MB. Formatos: JPG, PNG, GIF, WEBP</small>
                    </div>
                    
                    <div class="form-grupo">
                        <label for="banner">Banner de la tienda</label>
                        <?php if (!empty($tienda['banner'])): ?>
                            <div style="margin-bottom: 10px;">
                                <img src="<?php echo URL_BASE . 'uploads/' . h($tienda['banner']); ?>" 
                                     alt="Banner actual" style="width: 100%; height: 80px; object-fit: cover; border-radius: 8px;">
                                <p style="font-size: 0.8rem; color: #64748b;">Banner actual</p>
                            </div>
                        <?php endif; ?>
                        <input type="file" id="banner" name="banner" accept="image/*">
                    </div>
                </div>
            </div>
            
            <!-- Información adicional -->
            <h3 style="margin: 25px 0 15px; border-top: 1px solid #e2e8f0; padding-top: 20px;">📋 Información adicional</h3>
            
            <div class="form-grupo">
                <label for="horario">Horario de atención</label>
                <textarea id="horario" name="horario" rows="2" 
                          placeholder="Ej: Lunes a Viernes 9:00 AM - 5:00 PM"><?php echo h($tienda['horario'] ?? ''); ?></textarea>
            </div>
            
            <div class="form-grupo">
                <label for="metodos_pago">Métodos de pago aceptados</label>
                <textarea id="metodos_pago" name="metodos_pago" rows="2" 
                          placeholder="Ej: Transfermovil, Enzona, Efectivo en CUP..."><?php echo h($tienda['metodos_pago'] ?? ''); ?></textarea>
            </div>
            
            <div class="form-grupo">
                <label for="politica_envio">Política de envío/entrega</label>
                <textarea id="politica_envio" name="politica_envio" rows="2" 
                          placeholder="Ej: Entrega en 24-48 horas, envío a toda Cuba..."><?php echo h($tienda['politica_envio'] ?? ''); ?></textarea>
            </div>
            
            <button type="submit" class="btn-submit">
                <?php echo $esNueva ? '🏪 Crear Tienda' : '💾 Guardar Cambios'; ?>
            </button>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>