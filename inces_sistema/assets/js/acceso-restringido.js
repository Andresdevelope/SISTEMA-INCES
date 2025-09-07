/**
 * Script para controlar el acceso a secciones restringidas
 * Muestra un modal cuando un usuario auxiliar intenta acceder a secciones solo para administradores
 */

document.addEventListener('DOMContentLoaded', function() {
    // Verificar si el usuario actual es auxiliar
    const esUsuarioAuxiliar = document.body.dataset.userRole === 'Auxiliar';
    
    // Obtener todos los enlaces a secciones restringidas
    const enlacesRestringidos = document.querySelectorAll('.enlace-restringido');
    
    // Si el usuario es auxiliar, agregar evento a los enlaces restringidos
    if (esUsuarioAuxiliar && enlacesRestringidos.length > 0) {
        enlacesRestringidos.forEach(enlace => {
            enlace.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Mostrar el modal de acceso restringido
                const modal = new bootstrap.Modal(document.getElementById('accesoRestringidoModal'));
                modal.show();
            });
        });
    }
    
    // También podemos agregar la verificación a los botones o elementos del menú
    const botonesRestringidos = document.querySelectorAll('.boton-restringido');
    
    if (esUsuarioAuxiliar && botonesRestringidos.length > 0) {
        botonesRestringidos.forEach(boton => {
            boton.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Mostrar el modal de acceso restringido
                const modal = new bootstrap.Modal(document.getElementById('accesoRestringidoModal'));
                modal.show();
            });
        });
    }
});