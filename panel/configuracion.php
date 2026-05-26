<?php
/**
 * Configuración de cuenta del vendedor
 */
define('INICIADO', true);
require_once '../config.php';
require_once '../includes/conexion.php';
require_once '../includes/funciones.php';
require_once '../includes/sesion.php';
require_once '../includes/mensajes.php';

// Verificar acceso
if (!estaLogueado()) {
    mensajeFlash('error', 'Debes iniciar sesión.');
    redirigir(URL_BASE . 'auth/login.php');
}

$tituloPagina = 'Configuración';
$db = Conexion::obtenerInstancia()->getPDO();
$errores = [];

// Obtener datos del usuario
$stmt = $db->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$_SESSION['usuario_id']]);
$usuario = $stmt->fetch();

// Procesar cambio de datos personales
if (isset($_POST['accion']) && $_POST['accion'] === 'datos') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION[CSRF_TOKEN_NAME]) {
        $errores[] = 'Token de seguridad inválido.';
    }
    
    $nombre = trim($_POST['nombre'] ?? '');
    $apellidos = trim($_POST['apellidos'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    
    if (empty($nombre)) $errores[] = 'El nombre es obligatorio.';
    
    if (empty($errores)) {
        $stmt = $db->prepare("UPDATE usuarios SET nombre = ?, apellidos = ?, telefono = ? WHERE id = ?");
        $stmt->execute([$nombre, $apellidos, $telefono, $_SESSION['usuario_id']]);
        
        $_SESSION['usuario_nombre'] = $nombre;
        mensajeFlash('success', 'Datos actualizados correctamente.');
        redirigir(URL_BASE . 'panel/configuracion.php');
    }
}

// Procesar cambio de contraseña
if (isset($_POST['accion']) && $_POST['accion'] === 'password') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION[CSRF_TOKEN_NAME]) {
        $errores[] = 'Token de seguridad inválido.';
    }
    
    $passwordActual = $_POST['password_actual'] ?? '';
    $passwordNueva = $_POST['password_nueva'] ?? '';
    $passwordConfirmar = $_POST['password_confirmar'] ?? '';
    
    if (empty($passwordActual)) $errores[] = 'Debes ingresar tu contraseña actual.';
    if (strlen($passwordNueva) < 8) $errores[] = 'La nueva contraseña debe tener al menos 8 caracteres.';
    if ($passwordNueva !== $passwordConfirmar) $errores[] = 'Las contraseñas nuevas no coinciden.';
    
    if (empty($errores)) {
        if (!verificarPassword($passwordActual, $usuario['password_hash'])) {
            $errores[] = 'La contraseña actual es incorrecta.';
        } else {
            $nuevoHash = hashPassword($passwordNueva);
            $stmt = $db->prepare("UPDATE usuarios SET password_hash = ? WHERE id = ?");
            $stmt->execute([$nuevoHash, $_SESSION['usuario_id']]);
            mensajeFlash('success', 'Contraseña cambiada correctamente.');
            redirigir(URL_BASE . 'panel/configuracion.php');
        }
    }
}

// Obtener tienda para mostrar info
$tienda = obtenerMiTienda();

require_once '../includes/header.php';
?>

<div class="panel-layout">
    <aside class="panel-sidebar">
        <h3>📊 Panel</h3>
        <ul class="panel-menu">
            <li><a href="index.php">📋 Dashboard</a></li>
            <li><a href="tienda.php">🏪 Mi Tienda</a></li>
            <li><a href="categorias.php">📂 Categorías</a></li>
            <li><a href="productos.php">📦 Productos</a></li>
            <li><a href="configuracion.php" class="activo">⚙️ Configuración</a></li>
            <li><a href="renovar.php">💳 Renovar Plan</a></li>
            <li><a href="../auth/logout.php" style="color: #ef4444;">🚪 Salir</a></li>
        </ul>
    </aside>
    
    <div class="panel-content">
        <h2>⚙️ Configuración de Cuenta</h2>
        
        <?php if (!empty($errores)): ?>
            <div style="background: #FFEBEE; border-left: 4px solid #F44336; padding: 15px; margin-bottom: 20px; border-radius: 4px;">
                <?php foreach ($errores as $error): ?>
                    <p style="color: #c62828;">❌ <?php echo h($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <!-- Datos personales -->
        <div style="background: #f8fafc; padding: 25px; border-radius: 8px; margin-bottom: 25px;">
            <h3 style="margin-bottom: 20px;">👤 Datos Personales</h3>
            
            <form method="POST" action="">
                <input type="hidden" name="csrf_token" value="<?php echo generarCSRF(); ?>">
                <input type="hidden" name="accion" value="datos">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-grupo">
                        <label for="nombre">Nombre *</label>
                        <input type="text" id="nombre" name="nombre" value="<?php echo h($usuario['nombre']); ?>" required>
                    </div>
                    
                    <div class="form-grupo">
                        <label for="apellidos">Apellidos</label>
                        <input type="text" id="apellidos" name="apellidos" value="<?php echo h($usuario['apellidos']); ?>">
                    </div>
                </div>
                
                <div class="form-grupo">
                    <label for="email_display">Correo electrónico</label>
                    <input type="email" id="email_display" value="<?php echo h($usuario['email']); ?>" disabled
                           style="background: #e2e8f0; cursor: not-allowed;">
                    <small style="color: #64748b;">El correo electrónico no se puede cambiar.</small>
                </div>
                
                <div class="form-grupo">
                    <label for="telefono">Teléfono</label>
                    <input type="tel" id="telefono" name="telefono" value="<?php echo h($usuario['telefono']); ?>">
                </div>
                
                <div class="form-grupo">
                    <label>Tipo de cuenta</label>
                    <input type="text" value="<?php echo $usuario['tipo'] === 'vendedor' ? '🏪 Vendedor' : '🛍️ Comprador'; ?>" disabled
                           style="background: #e2e8f0; cursor: not-allowed;">
                </div>
                
                <button type="submit" class="btn-submit" style="width: auto; padding: 10px 25px;">💾 Guardar Datos</button>
            </form>
        </div>
        
        <!-- Cambiar contraseña -->
        <div style="background: #f8fafc; padding: 25px; border-radius: 8px; margin-bottom: 25px;">
            <h3 style="margin-bottom: 20px;">🔒 Cambiar Contraseña</h3>
            
            <form method="POST" action="">
                <input type="hidden" name="csrf_token" value="<?php echo generarCSRF(); ?>">
                <input type="hidden" name="accion" value="password">
                
                <div class="form-grupo">
                    <label for="password_actual">Contraseña actual *</label>
                    <input type="password" id="password_actual" name="password_actual" required>
                </div>
                
                <div class="form-grupo">
                    <label for="password_nueva">Nueva contraseña * (mínimo 8 caracteres)</label>
                    <input type="password" id="password_nueva" name="password_nueva" required minlength="8">
                </div>
                
                <div class="form-grupo">
                    <label for="password_confirmar">Confirmar nueva contraseña *</label>
                    <input type="password" id="password_confirmar" name="password_confirmar" required minlength="8">
                </div>
                
                <button type="submit" class="btn-submit" style="width: auto; padding: 10px 25px; background: #6366f1;">🔒 Cambiar Contraseña</button>
            </form>
        </div>
        
        <!-- Info de la tienda -->
        <?php if ($tienda): ?>
            <div style="background: #f0fdf4; padding: 25px; border-radius: 8px; border: 1px solid #bbf7d0;">
                <h3 style="margin-bottom: 15px; color: #166534;">🏪 Información de Mi Tienda</h3>
                <p><strong>Nombre:</strong> <?php echo h($tienda['nombre_tienda']); ?></p>
                <p><strong>URL:</strong> <?php echo URL_BASE . 'tienda/' . h($tienda['slug']); ?></p>
                <p><strong>Estado:</strong> <?php echo $tienda['activa'] ? '✅ Activa' : '⏸️ Inactiva'; ?></p>
                <p><strong>Verificada:</strong> <?php echo $tienda['verificada'] ? '✅ Sí' : '⏳ Pendiente'; ?></p>
                <p><strong>Visitas:</strong> <?php echo $tienda['visitas']; ?></p>
                <a href="tienda.php" style="display: inline-block; margin-top: 10px; color: #2563eb;">✏️ Editar tienda →</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>