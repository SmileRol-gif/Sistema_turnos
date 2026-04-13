function sumar(){
    n1 = $("#num1").val();
    n2 = $("#num2").val();
    $.ajax({
            type: "POST", // Método de envío
            url: "sumar.php", // Archivo PHP destino
            data: { num1: n1, num2:n2 }, // Datos a enviar
            success: function(response) {
                $('#resultado').html(response);
            }
        });
}

function generaFolio(){
    modulo =  $('#modulos').val(); //indice
    //texto = $("#modulos option:selected").text(); //texto
    //alert("el elemento seleccionado es " + texto);
     $.ajax({
            type: "POST", // Método de envío
            url: "generaFolio.php", // Archivo PHP destino
            data: { modulo: modulo }, // Datos a enviar
            success: function(response) {
                $('#folio').html(response);
            }
        });
    
}
