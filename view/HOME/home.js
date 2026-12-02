
$(document).ready(function () {

    // ==========================================
    // VARIABLES DEL DASHBOARD
    // ==========================================

    var graficoProductos = null;


    // ==========================================
    // INICIAR DASHBOARD
    // ==========================================

    cargarEstadisticas();

    actualizarFechaHora();

    // Actualizar fecha y hora cada 30 segundos
    setInterval(actualizarFechaHora, 30000);

    // Actualizar estadísticas cada 30 segundos
    setInterval(cargarEstadisticas, 30000);


    // ==========================================
    // FORMATEAR NÚMEROS
    // ==========================================

    function formatearNumero(valor) {

        return new Intl.NumberFormat('es-PY').format(valor);

    }


    // ==========================================
    // FECHA Y HORA DE PARAGUAY
    // ==========================================

    function actualizarFechaHora() {

        var ahora = new Date();

        var fecha = new Intl.DateTimeFormat('es-PY', {

            timeZone: 'America/Asuncion',
            day: '2-digit',
            month: '2-digit',
            year: 'numeric'

        }).format(ahora);


        var hora = new Intl.DateTimeFormat('es-PY', {

            timeZone: 'America/Asuncion',
            hour: '2-digit',
            minute: '2-digit',
            hour12: true

        }).format(ahora);


        $("#fechaSistema").text(fecha);
        $("#horaSistema").text(hora);

    }


    // ==========================================
    // MOSTRAR MENSAJES DE ERROR
    // ==========================================

    function mostrarError(mensaje) {

        $("#dashboardMensaje")
            .removeClass("d-none")
            .text(mensaje);

    }


    // ==========================================
    // CONSULTAR ESTADÍSTICAS EN MYSQL
    // ==========================================

    function cargarEstadisticas() {

        $.ajax({

            url: "../../controller/dashboard.php?op=estadisticas",

            type: "GET",

            dataType: "json",

            cache: false,

            success: function (respuesta) {

                // Comprobar respuesta del servidor
                if (respuesta.status !== "success") {

                    mostrarError(
                        respuesta.message ||
                        "No se pudieron cargar las estadísticas."
                    );

                    return;
                }


                // Ocultar mensajes anteriores
                $("#dashboardMensaje")
                    .addClass("d-none")
                    .text("");


                // Recuperar cantidades de MySQL
                var activos = Number(
                    respuesta.productos_activos
                ) || 0;


                var inactivos = Number(
                    respuesta.productos_inactivos
                ) || 0;


                var total = Number(
                    respuesta.total_productos
                ) || 0;


                // ==================================
                // CALCULAR PORCENTAJES
                // ==================================

                var porcentajeActivos = total > 0
                    ? Math.round((activos / total) * 100)
                    : 0;


                var porcentajeInactivos = total > 0
                    ? Math.round((inactivos / total) * 100)
                    : 0;


                // ==================================
                // ACTUALIZAR TARJETAS
                // ==================================

                $("#productosActivos").text(
                    formatearNumero(activos)
                );


                $("#productosInactivos").text(
                    formatearNumero(inactivos)
                );


                $("#totalProductos").text(
                    formatearNumero(total)
                );


                // ==================================
                // ACTUALIZAR DETALLE DEL GRÁFICO
                // ==================================

                $("#detalleActivos").text(
                    formatearNumero(activos) +
                    " (" + porcentajeActivos + "%)"
                );


                $("#detalleInactivos").text(
                    formatearNumero(inactivos) +
                    " (" + porcentajeInactivos + "%)"
                );


                // Mostrar mensaje cuando no hay productos
                $("#mensajeSinProductos").toggleClass(
                    "d-none",
                    total !== 0
                );


                // Actualizar gráfico
                actualizarGrafico(activos, inactivos);

            },


            // ==================================
            // ERROR DE COMUNICACIÓN
            // ==================================

            error: function (xhr) {

                // Si la sesión expiró
                if (xhr.status === 401) {

                    window.location.href = "../login/index.php";

                    return;
                }


                console.error(
                    "Error al cargar estadísticas:",
                    xhr.responseText
                );


                mostrarError(
                    "No se pudieron cargar las estadísticas. Verifique la conexión con la base de datos."
                );

            }

        });

    }


    // ==========================================
    // GRÁFICO CIRCULAR DE PRODUCTOS
    // ==========================================

    function actualizarGrafico(activos, inactivos) {

        var elemento = document.getElementById(
            "graficoProductos"
        );


        // Comprobar Chart.js
        if (!elemento || typeof Chart === "undefined") {

            console.error(
                "No se encontró Chart.js o el canvas del gráfico."
            );

            return;
        }


        // Datos del gráfico
        var datos = {

            labels: [
                "Productos activos",
                "Productos inactivos"
            ],

            datasets: [{

                data: [
                    activos,
                    inactivos
                ],

                backgroundColor: [
                    "#23bf08",
                    "#dc3545"
                ],

                borderColor: [
                    "#ffffff",
                    "#ffffff"
                ],

                borderWidth: 3,

                hoverBorderWidth: 3

            }]

        };


        // Opciones del gráfico
        var opciones = {

            responsive: true,

            maintainAspectRatio: false,

            cutoutPercentage: 68,

            legend: {

                display: false

            },

            tooltips: {

                callbacks: {

                    label: function (tooltipItem, data) {

                        var indice = tooltipItem.index;

                        var etiqueta = data.labels[indice] || "";

                        var valor =
                            data.datasets[0].data[indice] || 0;

                        return etiqueta + ": " +
                            formatearNumero(valor);

                    }

                }

            },

            animation: {

                animateScale: true,

                animateRotate: true

            }

        };


        // Actualizar gráfico existente
        if (graficoProductos) {

            graficoProductos.data.datasets[0].data = [
                activos,
                inactivos
            ];

            graficoProductos.update();

        } else {

            // Crear gráfico por primera vez
            graficoProductos = new Chart(
                elemento.getContext("2d"),
                {
                    type: "doughnut",
                    data: datos,
                    options: opciones
                }
            );

        }

    }

});
