<?php
define('INICIADO', true);
require_once 'config.php';
require_once 'includes/funciones.php';
require_once 'includes/sesion.php';
require_once 'includes/mensajes.php';

$tituloPagina = 'Términos y Condiciones';
require_once 'includes/header.php';
?>

<div class="contenedor" style="max-width: 900px; margin: 0 auto; padding: 40px 20px;">
    
    <h1 style="font-size: 2rem; margin-bottom: 10px;">📋 Términos y Condiciones</h1>
    <p style="color: #64748b; margin-bottom: 30px;">Última actualización: 25 de mayo de 2026</p>
    
    <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        
        <h2 style="color: #2563eb; margin-bottom: 15px;">1. Aceptación de los Términos</h2>
        <p>Al acceder y utilizar el sitio web <strong>dvllssoft.nat.cu</strong> (en adelante "el Marketplace" o "el Sitio"), usted acepta cumplir con estos Términos y Condiciones. Si no está de acuerdo con alguno de estos términos, le recomendamos no utilizar el Sitio.</p>
        <p>El Sitio es operado por <strong>Denny Vazquez Llerena</strong>, con domicilio en Tony Alomas #6, Corralillo, Villa Clara, Cuba, en calidad de titular del servicio de hospedaje contratado con la Empresa de Telecomunicaciones de Cuba S.A. (ETECSA).</p>
        
        <h2 style="color: #2563eb; margin: 25px 0 15px;">2. Descripción del Servicio</h2>
        <p>dvllssoft.nat.cu es un marketplace multi-tienda que permite a vendedores registrados publicar y gestionar sus productos, y a compradores explorar y contactar a dichos vendedores. El Sitio <strong>no realiza transacciones comerciales directas</strong>, sino que funciona como un espacio de vitrina y contacto entre compradores y vendedores.</p>
        <p>El servicio de hospedaje es prestado por ETECSA bajo el Contrato Específico No. 0300202600348089, en un entorno compartido con tecnología Linux y motor de base de datos MariaDB.</p>
        
        <h2 style="color: #2563eb; margin: 25px 0 15px;">3. Registro de Usuarios</h2>
        <h3 style="margin: 15px 0 10px;">3.1. Tipos de Usuarios</h3>
        <ul style="margin-left: 20px; margin-bottom: 15px;">
            <li><strong>Comprador:</strong> Usuario que explora productos y contacta vendedores.</li>
            <li><strong>Vendedor:</strong> Usuario que publica productos y gestiona su tienda.</li>
            <li><strong>Administrador:</strong> Responsable del funcionamiento general del Sitio.</li>
        </ul>
        
        <h3 style="margin: 15px 0 10px;">3.2. Requisitos de Registro</h3>
        <ul style="margin-left: 20px; margin-bottom: 15px;">
            <li>Ser mayor de 18 años.</li>
            <li>Proporcionar información veraz, actualizada y completa.</li>
            <li>Utilizar un correo electrónico válido como punto de contacto.</li>
            <li>Completar el cuestionario de configuración de tienda (vendedores).</li>
            <li>Aceptar estos Términos y Condiciones y la Política de Privacidad.</li>
        </ul>
        
        <h3 style="margin: 15px 0 10px;">3.3. Seguridad de la Cuenta</h3>
        <p>El usuario es responsable de mantener la confidencialidad de sus credenciales de acceso. El Sitio utiliza protocolos seguros (HTTPS/FTPS) para la transmisión de datos y almacena las contraseñas mediante cifrado bcrypt. Se recomienda cambiar la contraseña periódicamente.</p>
        
        <h2 style="color: #2563eb; margin: 25px 0 15px;">4. Obligaciones de los Vendedores</h2>
        <p>Los vendedores registrados se comprometen a:</p>
        <ol style="margin-left: 20px; margin-bottom: 15px;">
            <li>Publicar información veraz sobre sus productos, precios y condiciones de venta.</li>
            <li>Mantener actualizada la información de su tienda y productos.</li>
            <li>No publicar productos ilegales, prohibidos o que atenten contra la legislación cubana vigente.</li>
            <li>Responder a las consultas de los compradores en un plazo razonable.</li>
            <li>No utilizar el Sitio para publicidad de terceros no autorizada.</li>
            <li>Garantizar que los productos ofertados se corresponden con las categorías declaradas.</li>
            <li>Cumplir con las regulaciones sobre protección al consumidor aplicables en Cuba.</li>
        </ol>
        
        <h2 style="color: #2563eb; margin: 25px 0 15px;">5. Contenido Prohibido</h2>
        <p>Queda estrictamente prohibido publicar, transmitir o almacenar en el Sitio:</p>
        <ul style="margin-left: 20px; margin-bottom: 15px;">
            <li>Contenido que atente contra la independencia y soberanía nacional de la República de Cuba.</li>
            <li>Material obsceno, pornográfico, amenazante, racista, sexista o inapropiado.</li>
            <li>Calumnias, injurias, difamaciones o abusos hacia otros miembros o terceros.</li>
            <li>Programas maliciosos, virus, malware o información para su creación.</li>
            <li>Contenido que infrinja derechos de propiedad intelectual o industrial.</li>
            <li>Información falsa, engañosa o fraudulenta.</li>
            <li>Datos personales de terceros sin su consentimiento expreso.</li>
            <li>Spam, mensajes masivos no solicitados o cualquier forma de publicidad no autorizada.</li>
        </ul>
        
        <h2 style="color: #2563eb; margin: 25px 0 15px;">6. Foros y Comunicación</h2>
        <p>En caso de que el Sitio implemente funcionalidades de foro, se aplicarán las siguientes condiciones:</p>
        <ul style="margin-left: 20px; margin-bottom: 15px;">
            <li>Los temas del foro deben corresponderse con la temática general del Sitio.</li>
            <li>Se requiere autenticación y registro previo para participar.</li>
            <li>Existirá la figura del Moderador, responsable de revisar y aprobar los contenidos.</li>
            <li>El Moderador podrá eliminar contenidos inapropiados o desactualizados.</li>
            <li>Los usuarios podrán reportar conductas inapropiadas al Moderador.</li>
        </ul>
        
        <h2 style="color: #2563eb; margin: 25px 0 15px;">7. Responsabilidad</h2>
        <p><strong>7.1. Del Marketplace:</strong> El Sitio actúa como intermediario y no se responsabiliza por:</p>
        <ul style="margin-left: 20px; margin-bottom: 15px;">
            <li>La calidad, veracidad o exactitud de los productos publicados por los vendedores.</li>
            <li>Las transacciones, negociaciones o acuerdos entre compradores y vendedores.</li>
            <li>Interrupciones del servicio por causas ajenas al control del administrador.</li>
            <li>Pérdida de datos por contaminación de virus, intrusiones de terceros o fallas técnicas.</li>
        </ul>
        
        <p><strong>7.2. Del Servicio de Hospedaje (ETECSA):</strong> ETECSA no se responsabiliza del contenido de las informaciones alojadas por los usuarios, ni de las actualizaciones posteriores, así como de interrupciones del servicio o pérdida de datos resultantes de las causas mencionadas en el Contrato de Hospedaje.</p>
        
        <p><strong>7.3. Del Usuario:</strong> El usuario asume total responsabilidad civil y penal por los contenidos que publique y las actividades que realice en el Sitio, exonerando al administrador y a ETECSA de cualquier reclamación de terceros.</p>
        
        <h2 style="color: #2563eb; margin: 25px 0 15px;">8. Propiedad Intelectual</h2>
        <p>Los vendedores conservan todos los derechos sobre las imágenes, descripciones y contenidos de sus productos. Al publicar en el Sitio, otorgan al Marketplace una licencia no exclusiva para mostrar dicho contenido exclusivamente dentro de la plataforma.</p>
        <p>El diseño, código fuente y elementos gráficos del Sitio son propiedad de sus respectivos titulares y están protegidos por las leyes de propiedad intelectual.</p>
        
        <h2 style="color: #2563eb; margin: 25px 0 15px;">9. Protección de Datos Personales</h2>
        <p>El tratamiento de datos personales se rige por nuestra <a href="privacidad.php" style="color: #2563eb;">Política de Privacidad</a>, en cumplimiento de las regulaciones cubanas sobre protección de datos y las condiciones establecidas en el Contrato de Hospedaje con ETECSA.</p>
        
        <h2 style="color: #2563eb; margin: 25px 0 15px;">10. Suspensión y Terminación</h2>
        <p>El administrador se reserva el derecho de:</p>
        <ul style="margin-left: 20px; margin-bottom: 15px;">
            <li>Suspender o cancelar cuentas que incumplan estos Términos.</li>
            <li>Eliminar contenidos que violen las condiciones establecidas.</li>
            <li>Restringir el acceso a usuarios que hagan uso excesivo de los recursos del servidor.</li>
            <li>Notificar a las autoridades competentes en caso de actividades ilícitas.</li>
        </ul>
        <p>ETECSA podrá suspender el servicio de hospedaje si se detectan vulnerabilidades de seguridad no corregidas o usos que degraden el rendimiento del servidor compartido.</p>
        
        <h2 style="color: #2563eb; margin: 25px 0 15px;">11. Modificaciones</h2>
        <p>El administrador se reserva el derecho de modificar estos Términos y Condiciones en cualquier momento. Los cambios entrarán en vigor desde su publicación en el Sitio. Se recomienda a los usuarios revisar periódicamente esta página.</p>
        
        <h2 style="color: #2563eb; margin: 25px 0 15px;">12. Legislación Aplicable</h2>
        <p>Estos Términos y Condiciones se rigen por:</p>
        <ul style="margin-left: 20px; margin-bottom: 15px;">
            <li>La Constitución de la República de Cuba.</li>
            <li>Las normas jurídicas vigentes relacionadas con el comercio electrónico y las telecomunicaciones.</li>
            <li>El Contrato Específico de Prestación de Servicio de Hospedaje de Sitios Web No. 0300202600348089.</li>
            <li>Las Condiciones Generales del servicio de ETECSA.</li>
        </ul>
        
        <h2 style="color: #2563eb; margin: 25px 0 15px;">13. Contacto</h2>
        <p>Para cualquier consulta sobre estos Términos y Condiciones, puede contactarnos a través de:</p>
        <ul style="margin-left: 20px; margin-bottom: 15px;">
            <li>📧 Correo electrónico: <strong>dvazquez96@nauta.cu</strong></li>
            <li>📞 Teléfono: <strong><a href="https://wa.me/5355737784" target="_blank" style="color: #2563eb;">+53 55737784 (WhatsApp)</a></strong></li>
            <li>📍 Dirección: Refugio #4 e/ San Vicente y San Juan de Dios, Matanzas, Cuba</li>
        </ul>
        
        <p style="margin-top: 30px; padding: 15px; background: #f8fafc; border-radius: 8px; text-align: center;">
            Al utilizar este Sitio, usted declara haber leído, comprendido y aceptado estos Términos y Condiciones.
        </p>
        
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>