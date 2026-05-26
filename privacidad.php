<?php
define('INICIADO', true);
require_once 'config.php';
require_once 'includes/funciones.php';
require_once 'includes/sesion.php';
require_once 'includes/mensajes.php';

$tituloPagina = 'Política de Privacidad';
require_once 'includes/header.php';
?>

<div class="contenedor" style="max-width: 900px; margin: 0 auto; padding: 40px 20px;">
    
    <h1 style="font-size: 2rem; margin-bottom: 10px;">🔒 Política de Privacidad</h1>
    <p style="color: #64748b; margin-bottom: 30px;">Última actualización: 25 de mayo de 2026</p>
    
    <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        
        <h2 style="color: #2563eb; margin-bottom: 15px;">1. Responsable del Tratamiento</h2>
        <p><strong>Denny Vazquez Llerena</strong> (en adelante "el Responsable"), con documento de identidad No. 96042212982, domicilio en Tony Alomas #6, Corralillo, Villa Clara, Cuba, y dirección de contacto en Refugio #4 e/ San Vicente y San Juan de Dios, Matanzas, Cuba, es el titular del sitio web <strong>dvllssoft.nat.cu</strong> y responsable del tratamiento de los datos personales recopilados a través del mismo.</p>
        <p>Correo electrónico de contacto: <strong>dvazquez96@nauta.cu</strong></p>
        <p>Teléfono: <strong><a href="https://wa.me/5355737784" target="_blank" style="color: #2563eb;">+53 55737784 (WhatsApp)</a></strong></p>
        
        <h2 style="color: #2563eb; margin: 25px 0 15px;">2. Datos que Recopilamos</h2>
        <p>Para el correcto funcionamiento del Marketplace, recopilamos los siguientes datos:</p>
        
        <h3 style="margin: 15px 0 10px;">2.1. Datos de Registro</h3>
        <ul style="margin-left: 20px; margin-bottom: 15px;">
            <li>Nombre y apellidos</li>
            <li>Correo electrónico</li>
            <li>Número de teléfono (opcional)</li>
            <li>Tipo de cuenta (comprador o vendedor)</li>
        </ul>
        
        <h3 style="margin: 15px 0 10px;">2.2. Datos de Tienda (Vendedores)</h3>
        <ul style="margin-left: 20px; margin-bottom: 15px;">
            <li>Nombre de la tienda</li>
            <li>Descripción del negocio</li>
            <li>Dirección, ciudad y provincia</li>
            <li>Teléfono y WhatsApp de contacto</li>
            <li>Correo electrónico comercial</li>
            <li>Horario de atención</li>
            <li>Métodos de pago aceptados</li>
            <li>Logo y banner de la tienda</li>
        </ul>
        
        <h3 style="margin: 15px 0 10px;">2.3. Datos de Navegación</h3>
        <ul style="margin-left: 20px; margin-bottom: 15px;">
            <li>Dirección IP</li>
            <li>Tipo de navegador y sistema operativo</li>
            <li>Páginas visitadas y tiempo de permanencia</li>
            <li>Estadísticas de visitas (a través del servicio de ETECSA)</li>
        </ul>
        
        <h2 style="color: #2563eb; margin: 25px 0 15px;">3. Finalidad del Tratamiento</h2>
        <p>Los datos recopilados se utilizan para las siguientes finalidades:</p>
        <ol style="margin-left: 20px; margin-bottom: 15px;">
            <li><strong>Gestión de usuarios:</strong> Crear y administrar cuentas de comprador y vendedor.</li>
            <li><strong>Funcionamiento del Marketplace:</strong> Mostrar tiendas, productos e información de contacto.</li>
            <li><strong>Comunicación:</strong> Enviar notificaciones relacionadas con el servicio.</li>
            <li><strong>Seguridad:</strong> Prevenir fraudes, abusos y accesos no autorizados.</li>
            <li><strong>Estadísticas:</strong> Analizar el uso del Sitio para mejorar el servicio.</li>
            <li><strong>Cumplimiento legal:</strong> Atender requerimientos de autoridades competentes.</li>
        </ol>
        
        <h2 style="color: #2563eb; margin: 25px 0 15px;">4. Base Legal del Tratamiento</h2>
        <p>El tratamiento de datos personales se fundamenta en:</p>
        <ul style="margin-left: 20px; margin-bottom: 15px;">
            <li>El consentimiento expreso del usuario al registrarse y aceptar esta Política.</li>
            <li>La ejecución del servicio de Marketplace contratado por el usuario.</li>
            <li>El cumplimiento de obligaciones legales aplicables en la República de Cuba.</li>
            <li>El interés legítimo del Responsable en garantizar la seguridad del Sitio.</li>
        </ul>
        
        <h2 style="color: #2563eb; margin: 25px 0 15px;">5. Almacenamiento y Seguridad</h2>
        <p><strong>5.1. Ubicación de los Datos:</strong> Los datos se almacenan en servidores de ETECSA ubicados en la República de Cuba, bajo el servicio de hospedaje web compartido contratado.</p>
        
        <p><strong>5.2. Medidas de Seguridad:</strong></p>
        <ul style="margin-left: 20px; margin-bottom: 15px;">
            <li>Las credenciales de acceso se almacenan cifradas mediante algoritmo bcrypt.</li>
            <li>El acceso al panel de administración se realiza exclusivamente mediante HTTPS.</li>
            <li>La transferencia de archivos al servidor utiliza FTPS (FTP sobre TLS).</li>
            <li>Se implementa protección CSRF (Cross-Site Request Forgery) en todos los formularios.</li>
            <li>Se utiliza CAPTCHA para prevenir registros automatizados.</li>
            <li>ETECSA proporciona seguridad física y lógica en el centro de datos.</li>
            <li>Se realizan salvas de seguridad semanales y diarias de la base de datos.</li>
        </ul>
        
        <p><strong>5.3. Limitaciones:</strong> A pesar de las medidas implementadas, ninguna transmisión de datos por Internet es 100% segura. El usuario asume los riesgos inherentes al envío de información en línea.</p>
        
        <h2 style="color: #2563eb; margin: 25px 0 15px;">6. Conservación de los Datos</h2>
        <p>Los datos personales se conservarán:</p>
        <ul style="margin-left: 20px; margin-bottom: 15px;">
            <li>Mientras la cuenta del usuario permanezca activa.</li>
            <li>Hasta 30 días después de que el usuario solicite la eliminación de su cuenta.</li>
            <li>Por períodos mayores cuando sea requerido por obligaciones legales.</li>
            <li>Los datos de navegación y estadísticas se conservan según la programación de salvas de ETECSA (30 días para salvas diarias de base de datos).</li>
        </ul>
        
        <h2 style="color: #2563eb; margin: 25px 0 15px;">7. Compartición de Datos</h2>
        <p><strong>7.1. Datos visibles públicamente:</strong> La información de la tienda (nombre, descripción, teléfono, dirección, horario) y los productos publicados por los vendedores son visibles para todos los visitantes del Sitio.</p>
        
        <p><strong>7.2. Datos no compartidos:</strong> El correo electrónico y la contraseña de los usuarios NO son visibles públicamente ni se comparten con terceros.</p>
        
        <p><strong>7.3. Proveedores de servicio:</strong> ETECSA, como proveedor de hospedaje, tiene acceso técnico a los servidores donde se almacenan los datos, en cumplimiento de las condiciones del Contrato de Hospedaje.</p>
        
        <p><strong>7.4. Obligaciones legales:</strong> Los datos podrán ser comunicados a autoridades competentes cuando exista requerimiento legal.</p>
        
        <h2 style="color: #2563eb; margin: 25px 0 15px;">8. Cookies y Tecnologías Similares</h2>
        <p>El Sitio utiliza:</p>
        <ul style="margin-left: 20px; margin-bottom: 15px;">
            <li><strong>Cookies de sesión:</strong> Necesarias para el funcionamiento del inicio de sesión y el panel de usuario. Se eliminan al cerrar el navegador.</li>
            <li><strong>Cookies de seguridad:</strong> Token CSRF para prevenir ataques en formularios.</li>
        </ul>
        <p>El Sitio <strong>NO utiliza</strong> cookies de publicidad, seguimiento de terceros ni tecnologías de perfilado.</p>
        <p>El usuario puede configurar su navegador para rechazar cookies, aunque esto puede afectar el funcionamiento del Sitio.</p>
        
        <h2 style="color: #2563eb; margin: 25px 0 15px;">9. Derechos del Usuario</h2>
        <p>De acuerdo con la legislación cubana y las buenas prácticas en protección de datos, el usuario tiene derecho a:</p>
        <ul style="margin-left: 20px; margin-bottom: 15px;">
            <li><strong>Acceso:</strong> Conocer qué datos personales tenemos sobre usted.</li>
            <li><strong>Rectificación:</strong> Solicitar la corrección de datos inexactos o incompletos.</li>
            <li><strong>Cancelación:</strong> Solicitar la eliminación de sus datos cuando ya no sean necesarios.</li>
            <li><strong>Oposición:</strong> Oponerse al tratamiento de sus datos para fines específicos.</li>
        </ul>
        <p>Para ejercer estos derechos, envíe una solicitud al correo <strong>dvazquez96@nauta.cu</strong> con el asunto "Derechos de Protección de Datos", incluyendo su nombre completo y una descripción de su solicitud.</p>
        
        <h2 style="color: #2563eb; margin: 25px 0 15px;">10. Menores de Edad</h2>
        <p>El Sitio no está dirigido a menores de 18 años. No recopilamos intencionadamente datos de menores. Si un padre o tutor tiene conocimiento de que un menor ha proporcionado datos personales, le solicitamos que nos contacte para proceder a su eliminación.</p>
        
        <h2 style="color: #2563eb; margin: 25px 0 15px;">11. Enlaces a Terceros</h2>
        <p>El Sitio puede contener enlaces a sitios web externos (redes sociales de vendedores, métodos de pago externos, etc.). Esta Política de Privacidad no se aplica a dichos sitios, por lo que recomendamos revisar sus respectivas políticas.</p>
        
        <h2 style="color: #2563eb; margin: 25px 0 15px;">12. Notificación de Incidentes de Seguridad</h2>
        <p>En caso de detectarse alguna vulnerabilidad de seguridad que pueda afectar los datos personales, ETECSA notificará al Responsable del Sitio, quien a su vez informará a los usuarios afectados a través del correo electrónico registrado y/o mediante un aviso visible en el Sitio.</p>
        
        <h2 style="color: #2563eb; margin: 25px 0 15px;">13. Cambios en la Política de Privacidad</h2>
        <p>Esta Política de Privacidad podrá ser actualizada para reflejar cambios en las prácticas de tratamiento de datos o en la legislación aplicable. Los cambios se publicarán en esta página con la fecha de actualización correspondiente.</p>
        
        <h2 style="color: #2563eb; margin: 25px 0 15px;">14. Aceptación</h2>
        <p>Al registrarse en el Sitio y marcar la casilla de aceptación, el usuario declara haber leído, comprendido y aceptado esta Política de Privacidad, otorgando su consentimiento para el tratamiento de sus datos personales según lo aquí descrito.</p>
        
        <div style="margin-top: 30px; padding: 20px; background: #f0fdf4; border-left: 4px solid #22c55e; border-radius: 0 8px 8px 0;">
            <h3 style="color: #166534; margin-bottom: 10px;">✅ Compromiso con la Privacidad</h3>
            <p style="color: #166534;">En dvllssoft.nat.cu respetamos su privacidad y nos comprometemos a proteger sus datos personales conforme a la legislación cubana vigente, las condiciones del servicio de hospedaje de ETECSA y los más altos estándares de seguridad disponibles en nuestro entorno técnico.</p>
        </div>
        
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>