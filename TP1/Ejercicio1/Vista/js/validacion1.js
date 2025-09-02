$(document).ready(function () {
    $("#form1").validate({
        rules: {
            numero: {
                required: true
            }
        },
        messages: {
            numero: {
                required: "Ingrese un numero"
            }
        },
        errorPlacement: function(error, element){
            if(element.attr("name") == "numero"){
            error.appendTo("#error");
        }
    }
    })
})