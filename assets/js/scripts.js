/**
 * dvllssoft Market - Scripts principales
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // Confirmar eliminaciones
    document.querySelectorAll('.confirmar-eliminar').forEach(function(el) {
        el.addEventListener('click', function(e) {
            if (!confirm('¿Estás seguro de que deseas eliminar? Esta acción no se puede deshacer.')) {
                e.preventDefault();
            }
        });
    });
    
    // Auto-ocultar mensajes flash después de 5 segundos
    var flashMessages = document.querySelectorAll('.mensaje-flash');
    flashMessages.forEach(function(msg) {
        setTimeout(function() {
            msg.style.opacity = '0';
            msg.style.transition = 'opacity 0.5s';
            setTimeout(function() {
                msg.remove();
            }, 500);
        }, 5000);
    });
    
    // Validar formularios
    document.querySelectorAll('form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            var password = form.querySelector('input[type="password"]');
            var passwordConfirm = form.querySelectorAll('input[type="password"]')[1];
            
            if (password && passwordConfirm && password.value !== passwordConfirm.value) {
                e.preventDefault();
                alert('Las contraseñas no coinciden.');
            }
        });
    });
    
    // Toggle stock ilimitado
    var ilimitadoCheck = document.getElementById('ilimitado');
    var stockInput = document.getElementById('stock');
    if (ilimitadoCheck && stockInput) {
        ilimitadoCheck.addEventListener('change', function() {
            stockInput.disabled = this.checked;
            if (this.checked) {
                stockInput.value = '';
            }
        });
    }
    
});