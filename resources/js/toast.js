document.addEventListener('DOMContentLoaded', () => {

    const success = document.getElementById('toast-success');

    if(success){

        Swal.fire({

            toast:true,

            position:'top-end',

            icon:'success',

            title:success.dataset.message,

            timer:2500,

            timerProgressBar:true,

            showConfirmButton:false

        });

    }

    const error = document.getElementById('toast-error');

    if(error){

        Swal.fire({

            toast:true,

            position:'top-end',

            icon:'error',

            title:error.dataset.message,

            timer:3000,

            timerProgressBar:true,

            showConfirmButton:false

        });

    }

});