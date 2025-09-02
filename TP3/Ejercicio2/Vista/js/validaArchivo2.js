$(document).ready(function () {
    $("#formArchivo2").validate({
        rules: {
            archivo: {
                required: true
            },
        },
        messages: {
            archivo: {
                required: "Selecciona un archivo"
            }
        },
        errorClass: "text-danger ms-4"
    })
})