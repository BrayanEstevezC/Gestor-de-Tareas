
import Swal from 'sweetalert2';

const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
});

const alerts = {
    success(message) {
        return Toast.fire({
            icon: 'success',
            title: message,
        });
    },

    error(message) {
        return Swal.fire({
            icon: 'error',
            title: 'Ha ocurrido un error',
            text: message,
            confirmButtonColor: '#2563eb',
        });
    },

    confirm(message) {
        return Swal.fire({
            icon: 'warning',
            title: '¿Estás seguro?',
            text: message,
            showCancelButton: true,
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            reverseButtons: true,
        });
    },
};

export default alerts;
