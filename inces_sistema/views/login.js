// Listener para el botón completar registro
$("#completar-registro").on("click", function() {
    // Validar preguntas de seguridad
    var respuesta1 = $("#respuesta_seguridad_1").val();
    var respuesta2 = $("#respuesta_seguridad_2").val();
    
    if (!respuesta1 || !respuesta2) {
        alert("Por favor completa ambas preguntas de seguridad");
        return;
    }
    
    // Recopilar todos los datos
    var formData = {
        username: $("#registroForm input[name='username']").val(),
        email: $("#registroForm input[name='email']").val(),
        password: $("#registroForm input[name='password']").val(),
        pregunta_seguridad_1: "¿Cuál es tu color favorito?", // Añadir la pregunta de seguridad 1
        respuesta_seguridad_1: respuesta1,
        pregunta_seguridad_2: "¿Cuál es tu animal favorito?", // Añadir la pregunta de seguridad 2
        respuesta_seguridad_2: respuesta2
    };
    
    console.log("Datos a enviar:", formData); // Para depuración
    
    // Enviar formulario mediante AJAX
    $.ajax({
        url: "../controllers/procesar_registro.php",
        type: "POST",
        data: formData,
        dataType: "json",
        success: function(response) {
            // Cerrar el modal de preguntas de seguridad
            var modalSeguridad = bootstrap.Modal.getInstance(document.getElementById('modalSeguridad'));
            modalSeguridad.hide();
            
            if (response.success) {
                // Mostrar animación de palomita verde
                $(".success-checkmark").css("display", "flex");
                
                // Limpiar el formulario
                $("#registroForm")[0].reset();
                $("#formSeguridad")[0].reset();
                
                // Esperar 2 segundos y luego redirigir al login
                setTimeout(function() {
                    $(".success-checkmark").css("display", "none");
                    container.classList.remove('active');
                }, 2000);
            } else {
                // Mostrar mensaje de error
                $("#registro-error").text(response.mensaje).show();
            }
        },
        error: function(xhr, status, error) {
            // Cerrar el modal de preguntas de seguridad
            var modalSeguridad = bootstrap.Modal.getInstance(document.getElementById('modalSeguridad'));
            modalSeguridad.hide();
            
            console.error("Error en la solicitud AJAX:", xhr.responseText);
            $("#registro-error").text("Error al procesar la solicitud: " + error).show();
        }
    });
});