<?php
if (!defined('INICIADO')) { die('Acceso no autorizado'); }
// Verificar suscripción si es vendedor
if (isset($_SESSION['usuario_id']) && isset($_SESSION['usuario_tipo']) && $_SESSION['usuario_tipo'] === 'vendedor') {
    require_once __DIR__ . '/planes.php';
    $tiendaHeader = null;
    try {
        $dbHeader = Conexion::obtenerInstancia()->getPDO();
        $stmtHeader = $dbHeader->prepare("SELECT id FROM tiendas WHERE usuario_id = ? LIMIT 1");
        $stmtHeader->execute([$_SESSION['usuario_id']]);
        $tiendaHeader = $stmtHeader->fetch();
        
        if ($tiendaHeader) {
            verificarSuscripcion($tiendaHeader['id']);
        }
    } catch (Exception $e) {
        // Silencioso - no interrumpir la navegación
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Marketplace cubano - Encuentra productos de tiendas locales">
    <title><?php echo isset($tituloPagina) ? h($tituloPagina) . ' - ' : ''; ?>dvllssoft Market</title>
    <link rel="stylesheet" href="<?php echo URL_BASE; ?>assets/css/estilos.css">
</head>
<body>
    <header class="header-principal">
        <div class="contenedor header-contenido">
            <a href="<?php echo estaLogueado() ? URL_BASE . 'marketplace.php' : URL_BASE; ?>" class="logo">
                🛒 dvllssoft<span>Market</span>
            </a>
            
            <div class="buscador-header">
                <form action="<?php echo URL_BASE; ?>buscar.php" method="GET" class="form-busqueda">
                    <input type="text" name="q" placeholder="Buscar productos, tiendas..." 
                           value="<?php echo isset($_GET['q']) ? h($_GET['q']) : ''; ?>">
                    <button type="submit">🔍</button>
                </form>
            </div>
            
            <nav class="nav-principal">
                <?php if (estaLogueado()): ?>
                    <?php if (esVendedor()): ?>
                        <a href="<?php echo URL_BASE; ?>panel/" class="btn-nav">📊 Mi Panel</a>
                    <?php endif; ?>
                    <div class="menu-usuario">
                        <span class="nombre-usuario">👤 <?php echo h($_SESSION['usuario_nombre']); ?></span>
                        <div class="dropdown-menu">
                            <?php if (esVendedor()): ?>
                                <a href="<?php echo URL_BASE; ?>panel/configuracion.php">⚙️ Configuración</a>
                            <?php endif; ?>
                            <a href="<?php echo URL_BASE; ?>auth/logout.php">🚪 Cerrar Sesión</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?php echo URL_BASE; ?>auth/login.php" class="btn-nav">🔐 Iniciar Sesión</a>
                    <a href="<?php echo URL_BASE; ?>auth/registro.php" class="btn-nav btn-primario">✨ Registrarse</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    
    <main class="contenido-principal">
        <?php echo obtenerMensajeFlash(); ?>