$.validator.addMethod("password", function (value, element) {
    return this.optional(element) || /^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]+$/.test(value);
})
$.validator.addMethod("distintoUsuario", function (value, element) {
    return this.optional(element) || value !== $("#usuario").val();
})

$(document).ready(function () {
  $("#formLogin").validate({
    rules: {
      usuario: { 
        required: true 
      },
      clave: {
        required: true,
        minlength: 8,
        password: true,
        distintoUsuario: true
      }
    },
    messages: {
      usuario: {
        required: "Ingrese un nombre de usuario"
        },
      clave: {
        required: "Ingrese una contraseña",
        minlength: "Mínimo 8 caracteres",
        password: "Debe contener letras y números",
        distintoUsuario: "No puede ser igual al usuario"
      }
    },
    errorClass: "text-danger",
    errorPlacement: function(error, element){
      if(element.attr("name") == "usuario"){
        error.appendTo("#error-usuario");
      }else if (element.attr("name") == "clave") {
        error.appendTo("#error-clave");
      }
    }
  })
})
