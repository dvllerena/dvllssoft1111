<?php
/**
 * Registro de usuarios (compradores y vendedores)
 * Incluye CAPTCHA obligatorio (requisito ETECSA)
 */
define('INICIADO', true);
require_once '../config.php';
require_once '../includes/conexion.php';
require_once '../includes/funciones.php';
require_once '../includes/sesion.php';
require_once '../includes/mensajes.php';

$tituloPagina = 'Registro';
$errores = [];

// Si ya está logueado, redirigir
if (estaLogueado()) {
    redirigir(URL_BASE . 'marketplace.php');
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Verificar CSRF
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION[CSRF_TOKEN_NAME]) {
        $errores[] = 'Token de seguridad inválido. Recarga la página e intenta de nuevo.';
    }
    
    // Verificar CAPTCHA
    $input = strtoupper(trim($_POST['captcha'] ?? ''));
    $real = isset($_SESSION['captcha_codigo']) ? strtoupper($_SESSION['captcha_codigo']) : '';

    if (empty($input)) {
        $errores[] = 'Debes ingresar el código de verificación.';
    } elseif ($input !== $real) {
        $errores[] = 'Código incorrecto.';
    }

    // NO borrar el captcha de la sesión aquí
    // unset($_SESSION['captcha_codigo']); // Quitar esta línea
    
    // Obtener y sanitizar datos
    $nombre = trim($_POST['nombre'] ?? '');
    $apellidos = trim($_POST['apellidos'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    $tipo = $_POST['tipo'] ?? 'comprador';
    $telefono = trim($_POST['telefono'] ?? '');
    $terminos = isset($_POST['terminos']);
    
    // Validaciones
    if (empty($nombre)) {
        $errores[] = 'El nombre es obligatorio.';
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'Ingresa un correo electrónico válido.';
    }
    
    if (strlen($password) < 8) {
        $errores[] = 'La contraseña debe tener al menos 8 caracteres.';
    }
    
    if ($password !== $password_confirm) {
        $errores[] = 'Las contraseñas no coinciden.';
    }
    
    if (!in_array($tipo, ['comprador', 'vendedor'])) {
        $tipo = 'comprador';
    }
    
    if (!$terminos) {
        $errores[] = 'Debes aceptar los términos y condiciones.';
    }
    
    // Verificar email duplicado
    if (empty($errores)) {
        try {
            $db = Conexion::obtenerInstancia()->getPDO();
            $stmt = $db->prepare("SELECT id FROM usuarios WHERE email = ? LIMIT 1");
            $stmt->execute([$email]);
            
            if ($stmt->fetch()) {
                $errores[] = 'Este correo electrónico ya está registrado.';
            }
        } catch (PDOException $e) {
            $errores[] = 'Error al verificar el correo. Intenta de nuevo.';
        }
    }
    
    // Crear usuario si no hay errores
    if (empty($errores)) {
        try {
            $db = Conexion::obtenerInstancia()->getPDO();
            $password_hash = hashPassword($password);
            
            $stmt = $db->prepare("
                INSERT INTO usuarios (email, password_hash, nombre, apellidos, telefono, tipo, creado_en)
                VALUES (?, ?, ?, ?, ?, ?, NOW())
            ");
            $stmt->execute([$email, $password_hash, $nombre, $apellidos, $telefono, $tipo]);
            
            $usuario_id = $db->lastInsertId();
            
            // Iniciar sesión automáticamente
            $_SESSION['usuario_id'] = $usuario_id;
            $_SESSION['usuario_nombre'] = $nombre;
            $_SESSION['usuario_email'] = $email;
            $_SESSION['usuario_tipo'] = $tipo;
            
            // Mensaje de éxito
            mensajeFlash('success', '¡Registro exitoso! Bienvenido a dvllssoft Market.');
            
            // Redirigir según tipo
            if ($tipo === 'vendedor') {
                redirigir(URL_BASE . 'panel/tienda.php?nuevo=1');
            } else {
                redirigir(URL_BASE . 'marketplace.php');
            }
            
        } catch (PDOException $e) {
            $errores[] = 'Error al crear la cuenta. Por favor, intenta de nuevo.';
        }
        // Después de crear el usuario vendedor
        if ($tipo === 'vendedor') {
            $plan_id = intval($_POST['plan_id'] ?? 1);
            // La tienda se creará en panel/tienda.php con el plan seleccionado
            $_SESSION['plan_seleccionado'] = $plan_id;
        }
    }
}

require_once '../includes/header.php';
?>

<div class="form-container">
    <h2>✨ Crear Cuenta</h2>
    <p style="text-align: center; color: #64748b; margin-bottom: 25px;">
        Únete a dvllssoft Market
    </p>
    
    <?php if (!empty($errores)): ?>
        <div style="background: #FFEBEE; border-left: 4px solid #F44336; padding: 15px; margin-bottom: 20px; border-radius: 4px;">
            <?php foreach ($errores as $error): ?>
                <p style="color: #c62828; margin: 5px 0;">❌ <?php echo h($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="" novalidate>
        <input type="hidden" name="csrf_token" value="<?php echo generarCSRF(); ?>">
        
        <!-- Tipo de cuenta -->
        <div class="form-grupo">
            <label>Tipo de cuenta</label>
            <div style="display: flex; gap: 10px;">
                <label style="flex: 1; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; text-align: center; cursor: pointer; transition: all 0.3s;" 
                       onmouseover="this.style.borderColor='#2563eb'" onmouseout="this.style.borderColor='#e2e8f0'">
                    <input type="radio" name="tipo" value="comprador" checked style="margin-right: 5px;">
                    🛍️ Comprador
                </label>
                <label style="flex: 1; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; text-align: center; cursor: pointer; transition: all 0.3s;"
                       onmouseover="this.style.borderColor='#2563eb'" onmouseout="this.style.borderColor='#e2e8f0'">
                    <input type="radio" name="tipo" value="vendedor" style="margin-right: 5px;">
                    🏪 Vendedor
                </label>
            </div>
        </div>
        
        <div class="form-grupo">
            <label for="nombre">Nombre *</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo h($nombre ?? ''); ?>" required>
        </div>
        
        <div class="form-grupo">
            <label for="apellidos">Apellidos</label>
            <input type="text" id="apellidos" name="apellidos" value="<?php echo h($apellidos ?? ''); ?>">
        </div>
        
        <div class="form-grupo">
            <label for="email">Correo electrónico *</label>
            <input type="email" id="email" name="email" value="<?php echo h($email ?? ''); ?>" required>
        </div>
        
        <div class="form-grupo">
            <label for="telefono">Teléfono</label>
            <input type="tel" id="telefono" name="telefono" value="<?php echo h($telefono ?? ''); ?>" placeholder="+53 5XXXXXXX">
        </div>
        
        <div class="form-grupo">
            <label for="password">Contraseña * (mínimo 8 caracteres)</label>
            <input type="password" id="password" name="password" required minlength="8">
        </div>
        
        <div class="form-grupo">
            <label for="password_confirm">Confirmar contraseña *</label>
            <input type="password" id="password_confirm" name="password_confirm" required minlength="8">
        </div>

        <!-- Selección de Plan (solo para vendedores) -->
        <div id="seccion-plan" style="display: none;">
            <h3 style="margin: 20px 0 15px; border-top: 1px solid #e2e8f0; padding-top: 20px;">💳 Plan de Suscripción</h3>
            
            <p style="color: #64748b; margin-bottom: 15px; font-size: 0.9rem;">
                Selecciona tu plan. ¡El primer mes es <strong>GRATIS</strong>!
            </p>
            
            <?php
            require_once '../includes/planes.php';
            $planes = obtenerPlanes();
            ?>
            
            <div style="display: grid; gap: 10px; margin-bottom: 15px;">
                <?php foreach ($planes as $plan): ?>
                    <label style="display: flex; align-items: center; padding: 15px; border: 2px solid #e2e8f0; border-radius: 8px; cursor: pointer; transition: all 0.3s;"
                        onmouseover="this.style.borderColor='#2563eb'" onmouseout="this.style.borderColor='#e2e8f0'">
                        <input type="radio" name="plan_id" value="<?php echo $plan['id']; ?>" 
                            <?php echo $plan['duracion_meses'] == 1 ? 'checked' : ''; ?> 
                            style="margin-right: 12px;">
                        <div style="flex: 1;">
                            <strong><?php echo h($plan['nombre']); ?></strong>
                            <span style="color: #64748b; font-size: 0.85rem; display: block;">
                                <?php echo $plan['duracion_meses']; ?> mes(es)
                            </span>
                        </div>
                        <div style="font-weight: 700; font-size: 1.1rem; color: #2563eb;">
                            <?php if ($plan['precio'] == 0): ?>
                                GRATIS
                            <?php else: ?>
                                $<?php echo number_format($plan['precio'], 2); ?> CUP
                            <?php endif; ?>
                        </div>
                    </label>
                <?php endforeach; ?>
            </div>
            
            <p style="font-size: 0.85rem; color: #64748b; background: #f8fafc; padding: 10px; border-radius: 6px;">
                💡 <strong>Importante:</strong> Al finalizar tu período, deberás renovar tu plan para mantener tu tienda activa. 
                Si no renuevas, tu tienda entrará en estado suspendido hasta que realices el pago correspondiente.
            </p>
        </div>

        <script>
        // Mostrar/ocultar selección de plan según tipo de cuenta
        document.querySelectorAll('input[name="tipo"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                var seccionPlan = document.getElementById('seccion-plan');
                if (this.value === 'vendedor') {
                    seccionPlan.style.display = 'block';
                } else {
                    seccionPlan.style.display = 'none';
                }
            });
        });

        // Verificar al cargar la página
        window.addEventListener('load', function() {
            var vendedorSeleccionado = document.querySelector('input[name="tipo"][value="vendedor"]');
            if (vendedorSeleccionado && vendedorSeleccionado.checked) {
                document.getElementById('seccion-plan').style.display = 'block';
            }
        });
        </script>
        <!-- CAPTCHA -->
        <div class="form-grupo">
            <label>Código de verificación *</label>
            <div class="captcha-container">
                <img src="capcha.php?t=<?php echo time(); ?>" alt="CAPTCHA" class="captcha-imagen" 
                     style="height: 50px; cursor: pointer;" onclick="this.src='capcha.php?t='+Date.now()" 
                     title="Clic para recargar">
                <button type="button" class="captcha-refresh" onclick="this.previousElementSibling.src='capcha.php?t='+Date.now()" 
                        title="Recargar CAPTCHA">🔄</button>
            </div>
            <input type="text" name="captcha" placeholder="Ingresa el código de la imagen" required 
                   style="margin-top: 8px; text-transform: uppercase;" maxlength="6">
        </div>
        
        <!-- Términos -->
        <div class="form-grupo">
            <label style="display: flex; align-items: start; gap: 8px; font-weight: normal;">
                <input type="checkbox" name="terminos" value="1" required style="margin-top: 3px;">
                <span>Acepto los <a href="<?php echo URL_BASE; ?>terminos.php" target="_blank" style="color: #2563eb;">Términos y Condiciones</a> y la 
                <a href="<?php echo URL_BASE; ?>privacidad.php" target="_blank" style="color: #2563eb;">Política de Privacidad</a> *</span>
            </label>
        </div>
        
        <button type="submit" class="btn-submit">✨ Crear Cuenta</button>
        
        <p class="form-link">
            ¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a>
        </p>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>