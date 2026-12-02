
var tabla;

    $(document).ready(function () {

        // Conectar formulario
        $("#usuario_form").on("submit", function (e) {
            guardaryeditar(e);
        });


        //Listar los usuarios
        tabla = $("#usuario_data").DataTable({

            processing: true,
            serverSide: false,

            ajax: {
                url: "../../controller/usuario.php?op=listar",
                type: "GET",
                dataType: "json",
                dataSrc: "aaData",

                error: function (xhr) {
                    console.error(
                        "Error al listar usuarios:",
                        xhr.responseText
                    );
                }
            },

            destroy: true,
            responsive: true,
            info: true,
            pageLength: 10,
            dom : "frtip",
            order: [[0, "asc"]],

            language: {
                sProcessing: "Procesando...",
                
                sZeroRecords: "No se encontraron resultados",
                sEmptyTable: "Ningún dato disponible en esta tabla",
                sInfo: "Mostrando un total de _TOTAL_ registros",
                sInfoEmpty: "Mostrando un total de 0 registros",
                sInfoFiltered: "(filtrado de un total de _MAX_ registros)",
                sSearch: "Buscar:",
                sLoadingRecords: "Cargando...",

                oPaginate: {
                    sFirst: "Primero",
                    sLast: "Último",
                    sNext: "Siguiente",
                    sPrevious: "Anterior"
                }
            }

        });

    });


    //Registrar y editar usuario
    function guardaryeditar(e) {

        e.preventDefault();

        var formData = new FormData(
            $("#usuario_form")[0]
        );

        $.ajax({

            url: "../../controller/usuario.php?op=guardaryeditar",
            type: "POST",
            data: formData,

            contentType: false,
            processData: false,
            dataType: "json",

            success: function (datos) {

                if (datos.status === "success") {

                    // Limpiar formulario
                    $("#usuario_form")[0].reset();

                    // Cerrar modal
                    $("#modalmantenimiento").modal("hide");

                    // Actualizar listado
                    tabla.ajax.reload(null, false);

                    Swal.fire(
                        "Correcto",
                        datos.message,
                        "success"
                    );

                } else {

                    Swal.fire(
                        "Atención",
                        datos.message,
                        "warning"
                    );

                }

            },

            error: function (xhr, status, error) {

                console.error("Estado:", status);
                console.error("Error:", error);
                console.error("Respuesta PHP:", xhr.responseText);

                Swal.fire(
                    "Error",
                    "Ocurrió un problema al guardar el usuario.",
                    "error"
                );

            }

        });

    }


    //Editar usuario
    function editar(usu_id) {

        $.ajax({

            url: "../../controller/usuario.php?op=mostrar",
            type: "POST",

            data: {
                usu_id: usu_id
            },

            dataType: "json",

            success: function (datos) {

                // Verificar si existe el usuario
                if (datos.status === "error" || !datos.usu_id) {

                    Swal.fire(
                        "Atención",
                        datos.message || "No se encontró el usuario.",
                        "warning"
                    );

                    return;
                }

                // Cargar datos personales
                $("#usu_id").val(datos.usu_id);
                $("#usu_nom").val(datos.usu_nom);
                $("#usu_ci").val(datos.usu_ci);
                $("#usu_sesion").val(datos.usu_sesion);

                // Mostrar contraseña actual
                $("#grupo_clave_actual").removeClass("d-none");

                // Contraseña actual obligatoria
                $("#usu_clave_actual")
                    .val("")
                    .prop("required", true);

                // Nueva contraseña opcional
                $("#usu_clave")
                    .val("")
                    .prop("required", false)
                    .attr(
                        "placeholder",
                        "Dejar vacío para conservar la contraseña"
                    );

                // Cambiar título
                $("#mdltitulo").text("Editar Usuario");

                // Abrir modal
                $("#modalmantenimiento").modal("show");

            },

            error: function (xhr) {

                console.error(
                    "Error al consultar usuario:",
                    xhr.responseText
                );

                Swal.fire(
                    "Error",
                    "No se pudieron obtener los datos del usuario.",
                    "error"
                );

            }

        });

    }


    //Eliminar usuario de forma lógica
    function eliminar(usu_id) {

        Swal.fire({

            title: "¿Está seguro?",
            text: "El usuario será eliminado lógicamente del sistema.",
            icon: "warning",

            showCancelButton: true,
            confirmButtonText: "Sí, eliminar",
            cancelButtonText: "Cancelar",
            reverseButtons: true

        }).then((result) => {

            if (result.isConfirmed) {

                $.ajax({

                    url: "../../controller/usuario.php?op=eliminar",
                    type: "POST",

                    data: {
                        usu_id: usu_id
                    },

                    dataType: "json",

                    success: function (datos) {

                        if (datos.status === "success") {

                            // Actualizar tabla
                            tabla.ajax.reload(null, false);

                            Swal.fire(
                                "Eliminado",
                                datos.message,
                                "success"
                            );

                        } else {

                            Swal.fire(
                                "Atención",
                                datos.message,
                                "warning"
                            );

                        }

                    },

                    error: function (xhr) {

                        console.error(
                            "Error al eliminar:",
                            xhr.responseText
                        );

                        Swal.fire(
                            "Error",
                            "No se pudo completar la eliminación.",
                            "error"
                        );

                    }

                });

            }

        });

    }


    //Nuevo registro
    $(document).on("click", "#btnNuevo", function () {

        // Limpiar formulario
        $("#usuario_form")[0].reset();

        // Limpiar identificador
        $("#usu_id").val("");

        // Ocultar contraseña actual
        $("#grupo_clave_actual").addClass("d-none");

        // La contraseña actual no es necesaria al registrar
        $("#usu_clave_actual")
            .val("")
            .prop("required", false);

        // La nueva contraseña es obligatoria al registrar
        $("#usu_clave")
            .val("")
            .prop("required", true)
            .attr(
                "placeholder",
                "Ingrese la contraseña"
            );

        // Cambiar título
        $("#mdltitulo").text("Nuevo Registro");

        // Abrir modal
        $("#modalmantenimiento").modal("show");

    });
