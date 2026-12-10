document.addEventListener("DOMContentLoaded", function() {
    if (typeof flashMessages !== 'undefined' && flashMessages.length > 0) {
        flashMessages.forEach((msg, index) => {
            setTimeout(() => {
                Swal.fire({ icon: msg.tipo, title: msg.tipo === 'success' ? '¡Listo!' : 'Atención', text: msg.mensaje, confirmButtonColor: '#8c2f1f' });
            }, index * 500);
        });
    }
    document.querySelectorAll('a[data-confirm]').forEach(enlace => {
        enlace.addEventListener('click', function(e) {
            e.preventDefault(); const url = this.getAttribute('href'); const mensaje = this.getAttribute('data-confirm');
            Swal.fire({ title: '¿Estás seguro?', text: mensaje, icon: 'warning', showCancelButton: true, confirmButtonColor: '#8c2f1f', cancelButtonColor: '#7a6a5c', confirmButtonText: 'Sí, eliminar', cancelButtonText: 'Cancelar' }).then((result) => { if (result.isConfirmed) window.location.href = url; });
        });
    });
});