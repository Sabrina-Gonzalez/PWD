$(document).ready(function(){
    $.validator.addMethod("soloLetras", function(value) {
    return /^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$/.test(value);
})
    $("#formCine").validate({
        rules: {
            titulo: {
                required: true,
                soloLetras: true
            },
            actores: {
                required: true,
                soloLetras: true
            },
            director: {
                required: true,
                soloLetras: true
            },
            guion: {
                required: true,
                soloLetras: true
            },
            produccion: {
                required: true
            },
            anio: {
                required: true,
                min: 1960,
                max: new Date().getFullYear(),
                digits: true
            },
            nacionalidad: {
                required: true,
                soloLetras: true
            },
            genero: {
                required: true
            },
            duracion: {
                required: true,
                maxlength: 3,
                digits: true
            },
            edad: {
                required: true
            },
            sinopsis: {
                required: true
            }
        },
        messages: {
            titulo: {
                required: "Ingrese titulo",
                soloLetras: "Solo letras"
            },
            actores: {
                required: "Ingrese actores",
                soloLetras: "Solo letras"
            },
            director: {
                required: "Ingrese director",
                soloLetras: "Solo letras"
            },
            guion: {
                required: "Ingrese guion",
                soloLetras: "Solo letras"
            },
            produccion: {
                required: "Ingrese produccion"
            },
            anio: {
                required: "Ingrese Año",
                min: "El año tiene que ser mayor a 1960",
                max: "El año no puede ser mayor al actual",
                digits: "Solo numeros"
            },
            nacionalidad: {
                required: "Ingrese nacionalidad",
                soloLetras: "Solo letras"
            },
            genero: {
                required: "Ingrese una opcion"
            },
            duracion: {
                required: "Ingrese duracion",
                maxlength: "Maximo 3 digitos",
                digits: "Solo numeros"
            },
            edad: {
                required: "Ingrese edad"
            },
            sinopsis: {
                required: "Ingrese sinopsis"
            },
        },
        errorPlacement: function(error, element){
            if(element.attr("name") == "edad"){
                error.appendTo("#grupo-edad");
            }else if(element.attr("name") == "duracion"){
                error.appendTo("#grupo-duracion");
            }else {
                error.insertAfter(element);
            }
        },
        errorClass: "text-danger"
    })
})