
$(document).ready(function () {

    //Elementos del formulario de login 
    const formulario = $("#login_form");
    const mensaje = $("#login_mensaje");
    const boton = $("#btnLogin");


    //Se envia el formulario para validar el usuario y contraseña
    formulario.on("submit", function (e) {

        e.preventDefault();

        const usu_sesion = $.trim($("#usu_sesion").val());
        const usu_clave = $("#usu_clave").val();

        // Ocultar mensajes anteriores
        mensaje.addClass("d-none").text("");

        // Validar campos
        if (usu_sesion === "" || usu_clave === "") {

            mostrarMensaje(
                "Ingrese su nombre de usuario y contraseña."
            );

            return;
        }

        // Deshabilitar botón mientras se procesa
        const textoOriginal = boton.text();

        boton
            .prop("disabled", true)
            .text("Verificando...");


        //Se inicia la peticion ajax para validar el usuario y contraseña
        $.ajax({

            url: "../../controller/login.php?op=login",
            type: "POST",

            data: formulario.serialize(),

            dataType: "json",

            success: function (respuesta) {

                if (respuesta.status === "success") {

                    // Redirigir después de iniciar sesión
                    window.location.href =
                        respuesta.redirect || "../../view/HOME/";

                } else {

                    mostrarMensaje(
                        respuesta.message ||
                        "Usuario o contraseña incorrectos."
                    );

                    $("#usu_clave").val("");
                }

            },

            error: function (xhr, status, error) {

                console.error("Estado:", status);
                console.error("Error:", error);
                console.error("Respuesta:", xhr.responseText);

                mostrarMensaje(
                    "Ocurrió un error al comunicarse con el servidor."
                );

            },

            complete: function () {

                boton
                    .prop("disabled", false)
                    .text(textoOriginal);

            }

        });

    });


    //Mostrar mensaje 
    function mostrarMensaje(texto) {

        mensaje
            .removeClass("d-none")
            .text(texto);

    }

});
