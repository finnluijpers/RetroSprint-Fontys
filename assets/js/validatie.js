document.getElementById('form').addEventListener('submit', function (event) {
    if (this.checkValidity() === false) {
        event.preventDefault();
        event.stopPropagation();
    } else {
        document.getElementById('buttonText').classList.add('d-none');
        document.getElementById('spinner').classList.remove('d-none');
    }
    this.classList.add('was-validated');
});

(() => {
    'use strict'

    const forms = document.querySelectorAll('.needs-validation')

    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }

            form.classList.add('was-validated')
        }, false)
    })
})()