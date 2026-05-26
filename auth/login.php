<?php
/**
 * Inicio de sesión
 */
define('INICIADO', true);
require_once '../config.php';
require_once '../includes/conexion.php';
require_once '../includes/funciones.php';
require_once '../includes/sesion.php';
require_once '../includes/mensajes.php';

$tituloPagina = 'Iniciar Sesión';
$errores = [];

// Si ya está logueado, redirigir
if (estaLogueado()) {
    redirigir(URL_BASE . 'marketplace.php');
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Verificar CSRF
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION[CSRF_TOKEN_NAME]) {
        $errores[] = 'Token de seguridad inválido.';
    }
    
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    
    if (empty($email)) {
        $errores[] = 'Ingresa tu correo electrónico.';
    }
    
    if (empty($password)) {
        $errores[] = 'Ingresa tu contraseña.';
    }
    
    if (empty($errores)) {
        try {
            $db = Conexion::obtenerInstancia()->getPDO();
            
            // Buscar usuario
            $stmt = $db->prepare("SELECT * FROM usuarios WHERE email = ? AND activo = 1 LIMIT 1");
            $stmt->execute([$email]);
            $usuario = $stmt->fetch();
            
            // Verificar si está bloqueado
            if ($usuario && $usuario['bloqueado_hasta'] && strtotime($usuario['bloqueado_hasta']) > time()) {
                $minutos = ceil((strtotime($usuario['bloqueado_hasta']) - time()) / 60);
                $errores[] = "Cuenta bloqueada por seguridad. Intenta de nuevo en {$minutos} minutos.";
            }
            // Verificar contraseña
            elseif ($usuario && verificarPassword($password, $usuario['password_hash'])) {
                // Login exitoso
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nombre'] = $usuario['nombre'];
                $_SESSION['usuario_email'] = $usuario['email'];
                $_SESSION['usuario_tipo'] = $usuario['tipo'];
                
                // Resetear intentos fallidos
                $stmt = $db->prepare("UPDATE usuarios SET intentos_fallidos = 0, bloqueado_hasta = NULL, ultimo_acceso = NOW() WHERE id = ?");
                $stmt->execute([$usuario['id']]);
                
                mensajeFlash('success', '¡Bienvenido de nuevo, ' . h($usuario['nombre']) . '!');
                
                // Redirigir según tipo
                if ($usuario['tipo'] === 'vendedor') {
                    redirigir(URL_BASE . 'panel/');
                } else {
                    redirigir(URL_BASE);
                }
                
            } else {
                // Login fallido
                if ($usuario) {
                    $intentos = $usuario['intentos_fallidos'] + 1;
                    $bloqueo = null;
                    
                    if ($intentos >= MAX_INTENTOS_LOGIN) {
                        $bloqueo = date('Y-m-d H:i:s', time() + TIEMPO_BLOQUEO);
                        $errores[] = 'Demasiados intentos fallidos. Cuenta bloqueada por 15 minutos.';
                    } else {
                        $errores[] = 'Contraseña incorrecta. Intentos restantes: ' . (MAX_INTENTOS_LOGIN - $intentos);
                    }
                    
                    $stmt = $db->prepare("UPDATE usuarios SET intentos_fallidos = ?, bloqueado_hasta = ? WHERE id = ?");
                    $stmt->execute([$intentos, $bloqueo, $usuario['id']]);
                } else {
                    $errores[] = 'Correo electrónico o contraseña incorrectos.';
                }
            }
            
        } catch (PDOException $e) {
            $errores[] = 'Error al iniciar sesión. Intenta de nuevo.';
        }
    }
}

require_once '../includes/header.php';
?>

<div class="form-container">
    <h2>🔐 Iniciar Sesión</h2>
    <p style="text-align: center; color: #64748b; margin-bottom: 25px;">
        Accede a tu cuenta en dvllssoft Market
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
        
        <div class="form-grupo">
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" value="<?php echo h($email ?? ''); ?>" 
                   required autofocus placeholder="ejemplo@nauta.cu">
        </div>
        
        <div class="form-grupo">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required placeholder="••••••••">
        </div>
        
        <button type="submit" class="btn-submit">🔐 Iniciar Sesión</button>
        
        <p class="form-link">
            ¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a>
        </p>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>