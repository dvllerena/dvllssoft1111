<?php
/**
 * Página principal - Landing Page con acceso al Marketplace
 */
define('INICIADO', true);
require_once 'config.php';
require_once 'includes/conexion.php';
require_once 'includes/funciones.php';
require_once 'includes/sesion.php';
require_once 'includes/mensajes.php';

// Si ya está logueado, redirigir al marketplace
if (estaLogueado()) {
    redirigir(URL_BASE . 'marketplace.php');
}

$tituloPagina = 'Bienvenido';
require_once 'includes/header.php';
?>

<!-- HERO PRINCIPAL -->
<section style="background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 50%, #10b981 100%); color: white; padding: 80px 20px; text-align: center;">
    <div class="contenedor">
        <h1 style="font-size: 2.8rem; margin-bottom: 15px; font-weight: 800;">
            🛒 dvllssoft<span style="color: #10b981;">Market</span>
        </h1>
        <p style="font-size: 1.3rem; opacity: 0.95; max-width: 700px; margin: 0 auto 30px;">
            El marketplace cubano donde las tiendas locales conectan con sus clientes. 
            Compra, vende y descubre productos de emprendedores de toda Cuba.
        </p>
        <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
            <a href="auth/login.php" style="background: white; color: #2563eb; padding: 15px 35px; border-radius: 30px; font-weight: 700; font-size: 1.1rem; text-decoration: none; transition: transform 0.3s;">
                🔐 Iniciar Sesión
            </a>
            <a href="auth/registro.php" style="background: #10b981; color: white; padding: 15px 35px; border-radius: 30px; font-weight: 700; font-size: 1.1rem; text-decoration: none; transition: transform 0.3s;">
                ✨ Crear Cuenta Gratis
            </a>
        </div>
    </div>
</section>

<!-- ¿QUÉ ES DVLLSSOFT MARKET? -->
<section style="padding: 60px 20px; background: white;">
    <div class="contenedor" style="max-width: 900px; margin: 0 auto; text-align: center;">
        <h2 style="font-size: 2rem; margin-bottom: 20px; color: #1e293b;">¿Qué es dvllssoft Market?</h2>
        <p style="font-size: 1.1rem; color: #64748b; line-height: 1.8; max-width: 750px; margin: 0 auto;">
            Somos una plataforma <strong>100% cubana</strong> que permite a emprendedores, negocios locales y 
            trabajadores por cuenta propia crear su propia tienda en línea, publicar sus productos y 
            conectar con clientes de toda Cuba. Los compradores pueden explorar múltiples tiendas, 
            comparar productos y contactar directamente a los vendedores.
        </p>
    </div>
</section>

<!-- ¿CÓMO FUNCIONA? -->
<section style="padding: 60px 20px; background: #f8fafc;">
    <div class="contenedor" style="max-width: 1000px; margin: 0 auto;">
        <h2 style="font-size: 2rem; text-align: center; margin-bottom: 50px; color: #1e293b;">¿Cómo funciona?</h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px;">
            
            <!-- Paso 1 -->
            <div style="background: white; padding: 30px; border-radius: 12px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.08); transition: transform 0.3s;">
                <div style="width: 70px; height: 70px; background: #2563eb; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; font-weight: bold; margin: 0 auto 20px;">
                    1
                </div>
                <h3 style="margin-bottom: 10px; color: #1e293b;">📝 Regístrate</h3>
                <p style="color: #64748b; line-height: 1.6;">
                    Crea tu cuenta gratis como <strong>comprador</strong> o <strong>vendedor</strong>. 
                    Solo necesitas un correo electrónico válido.
                </p>
            </div>
            
            <!-- Paso 2 -->
            <div style="background: white; padding: 30px; border-radius: 12px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.08); transition: transform 0.3s;">
                <div style="width: 70px; height: 70px; background: #10b981; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; font-weight: bold; margin: 0 auto 20px;">
                    2
                </div>
                <h3 style="margin-bottom: 10px; color: #1e293b;">🏪 Configura tu Tienda</h3>
                <p style="color: #64748b; line-height: 1.6;">
                    Si eres vendedor, crea tu tienda con logo, banner, descripción, categorías y 
                    métodos de contacto.
                </p>
            </div>
            
            <!-- Paso 3 -->
            <div style="background: white; padding: 30px; border-radius: 12px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.08); transition: transform 0.3s;">
                <div style="width: 70px; height: 70px; background: #6366f1; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; font-weight: bold; margin: 0 auto 20px;">
                    3
                </div>
                <h3 style="margin-bottom: 10px; color: #1e293b;">📦 Publica Productos</h3>
                <p style="color: #64748b; line-height: 1.6;">
                    Agrega tus productos con fotos, precios, descripciones y categorías. 
                    ¡Tus productos serán visibles para todos los compradores!
                </p>
            </div>
            
            <!-- Paso 4 -->
            <div style="background: white; padding: 30px; border-radius: 12px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.08); transition: transform 0.3s;">
                <div style="width: 70px; height: 70px; background: #f59e0b; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; font-weight: bold; margin: 0 auto 20px;">
                    4
                </div>
                <h3 style="margin-bottom: 10px; color: #1e293b;">🔍 Explora y Conecta</h3>
                <p style="color: #64748b; line-height: 1.6;">
                    Los compradores exploran tiendas y productos. Contactan directamente a los 
                    vendedores para concretar la compra.
                </p>
            </div>
            
        </div>
    </div>
</section>

<!-- VENTAJAS -->
<section style="padding: 60px 20px; background: white;">
    <div class="contenedor" style="max-width: 900px; margin: 0 auto;">
        <h2 style="font-size: 2rem; text-align: center; margin-bottom: 40px; color: #1e293b;">¿Por qué usar dvllssoft Market?</h2>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
            <div>
                <h3 style="color: #2563eb; margin-bottom: 10px;">🆓 Completamente Gratis</h3>
                <p style="color: #64748b;">Sin costos ocultos. Crea tu tienda y publica productos sin pagar nada.</p>
            </div>
            <div>
                <h3 style="color: #2563eb; margin-bottom: 10px;">🇨🇺 100% Cubano</h3>
                <p style="color: #64748b;">Alojado en servidores de ETECSA, diseñado para las necesidades del mercado cubano.</p>
            </div>
            <div>
                <h3 style="color: #2563eb; margin-bottom: 10px;">🔒 Seguro</h3>
                <p style="color: #64748b;">Conexiones encriptadas, contraseñas cifradas y protección de datos.</p>
            </div>
            <div>
                <h3 style="color: #2563eb; margin-bottom: 10px;">📱 Multi-tienda</h3>
                <p style="color: #64748b;">Cada vendedor tiene su propia tienda independiente con sus categorías y productos.</p>
            </div>
            <div>
                <h3 style="color: #2563eb; margin-bottom: 10px;">📞 Contacto Directo</h3>
                <p style="color: #64748b;">Sin intermediarios. Compradores y vendedores se comunican directamente.</p>
            </div>
            <div>
                <h3 style="color: #2563eb; margin-bottom: 10px;">📊 Panel de Control</h3>
                <p style="color: #64748b;">Gestión completa de tu tienda, productos y categorías desde un panel intuitivo.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA FINAL -->
<section style="background: linear-gradient(135deg, #2563eb, #10b981); color: white; padding: 60px 20px; text-align: center;">
    <div class="contenedor">
        <h2 style="font-size: 2rem; margin-bottom: 15px;">¿Listo para empezar?</h2>
        <p style="font-size: 1.1rem; opacity: 0.95; margin-bottom: 30px;">
            Únete a dvllssoft Market y conecta con clientes de toda Cuba.
        </p>
        <a href="auth/registro.php" style="background: white; color: #2563eb; padding: 15px 40px; border-radius: 30px; font-weight: 700; font-size: 1.1rem; text-decoration: none;">
            ✨ Crear Cuenta Gratis
        </a>
        <p style="margin-top: 15px; font-size: 0.9rem; opacity: 0.8;">
            ¿Ya tienes cuenta? <a href="auth/login.php" style="color: white; font-weight: 600;">Inicia sesión aquí</a>
        </p>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>