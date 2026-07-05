document.addEventListener('DOMContentLoaded', () => {

    document.addEventListener('submit', function (e) {

        if (!e.target.classList.contains('delete-form')) {
            return;
        }

        e.preventDefault();

        const form = e.target;

        Swal.fire({
            title: 'Yakin?',
            text: 'Data yang dihapus tidak dapat dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {

            if (result.isConfirmed) {
                HTMLFormElement.prototype.submit.call(form);
            }

        });

    });

});