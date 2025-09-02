$(document).ready(function () {
    $("#form2").validate({
    rules: {
        lunes: {
            required: true,
            number: true,
            maxlength: 1
        },
        martes: {
            required: true,
            number: true,
            maxlength: 1
        },
        miercoles: {
            required: true,
            number: true,
            maxlength: 1
        },
        jueves: {
            required: true,
            number: true,
            maxlength: 1
        },
        viernes: {
            required: true,
            number: true,
            maxlength: 1
        }
    },
    messages: {
        lunes: {
            required: "Ingrese una hora (numero del 0-9)",
            number: "Ingrese un numero del 0-9",
            maxlength: "Ingrese un solo digito"
        },
        martes: {
            required: "Ingrese una hora (numero del 0-9)",
            number: "Ingrese un numero del 0-9",
            maxlength: "Ingrese un solo digito"
        },
        miercoles: {
            required: "Ingrese una hora (numero del 0-9)",
            number: "Ingrese un numero del 0-9",
            maxlength: "Ingrese un solo digito"
        },
        jueves: {
            required: "Ingrese una hora (numero del 0-9)",
            number: "Ingrese un numero del 0-9",
            maxlength: "Ingrese un solo digito"
        },
        viernes: {
            required: "Ingrese una hora (numero del 0-9)",
            number: "Ingrese un numero del 0-9",
            maxlength: "Ingrese solo un digito"
        }
    }
    })
})