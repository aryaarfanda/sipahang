window.SiPahangNotify = (function () {
    function toast(type, message) {
        if (typeof Swal === 'undefined') {
            alert(message);
            return;
        }
        const iconMap = {
            success: 'success',
            error: 'error',
            warning: 'warning',
            info: 'info',
        };
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: iconMap[type] || 'info',
            title: message,
            showConfirmButton: false,
            timer: 4200,
            timerProgressBar: true,
        });
    }

    function confirmDelete(form, label) {
        if (typeof Swal === 'undefined') {
            if (confirm('Hapus ' + label + '?')) {
                form.submit();
            }
            return;
        }
        Swal.fire({
            title: 'Hapus Data?',
            text: 'Anda yakin ingin menghapus ' + label + '? Tindakan ini tidak dapat dibatalkan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            cancelButtonColor: '#334155',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
        }).then((res) => {
            if (res.isConfirmed) {
                form.submit();
            }
        });
    }

    return { toast, confirmDelete };
})();

