<?php
if (!defined('INICIADO')) { die('Acceso no autorizado'); }
?>
    </main>
    
    <footer class="footer-principal">
        <div class="contenedor footer-contenido">
            <div class="footer-col">
                <h4>🛒 dvllssoft Market</h4>
                <p>Marketplace cubano donde las tiendas locales conectan con sus clientes.</p>
            </div>
            
            <div class="footer-col">
                <h4>Enlaces</h4>
                <a href="<?php echo URL_BASE; ?>">Inicio</a>
                <a href="<?php echo URL_BASE; ?>auth/registro.php">Registrar Tienda</a>
                <a href="<?php echo URL_BASE; ?>auth/login.php">Iniciar Sesión</a>
                <a href="<?php echo URL_BASE; ?>terminos.php">Términos y Condiciones</a>
                <a href="<?php echo URL_BASE; ?>privacidad.php">Política de Privacidad</a>
            </div>
            
            <div class="footer-col">
                <h4>Contacto</h4>
                <p>📧 dvazquez96@nauta.cu</p>
                <p>📞 +53 55737784</p>
                <p>📞 <a href="https://wa.me/5355737784" target="_blank" style="color: #25D366;">+53 55737784 (WhatsApp)</a></p>
            </div>
        </div>
        
        <div class="footer-copy">
            <p>&copy; <?php echo date('Y'); ?> dvllssoft.nat.cu - Todos los derechos reservados.</p>
        </div>
    </footer>
    
    <script src="<?php echo URL_BASE; ?>assets/js/scripts.js"></script>
</body>
</html>