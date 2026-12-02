
<?php

    //Iniciar sesion y verificar
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    header("Content-Type: application/json; charset=utf-8");


    //funcion para devolver respuestas
    function responder_dashboard($status, $message, $data = [])
    {
        echo json_encode(
            array_merge(
                [
                    "status" => $status,
                    "message" => $message
                ],
                $data
            ),
            JSON_UNESCAPED_UNICODE
        );

        exit;
    }


    //Verificar a usuario 
    if (
        empty($_SESSION["autenticado"]) ||
        empty($_SESSION["usu_id"])
    ) {

        http_response_code(401);

        responder_dashboard(
            "error",
            "La sesión no está autenticada. Inicie sesión nuevamente."
        );
    }


    //obtener operacion
    $op = $_GET["op"] ?? "";


    //Consultar
    if ($op === "estadisticas") {

        try {

            // Importar conexión y modelo
            require_once __DIR__ . "/../config/conexion.php";
            require_once __DIR__ . "/../model/Producto.php";

            // Crear instancia del modelo
            $producto = new Producto();

            // Obtener estadísticas desde MySQL
            $estadisticas = $producto->get_estadisticas_productos();

            // Devolver resultados
            responder_dashboard(
                "success",
                "Estadísticas obtenidas correctamente.",
                [
                    "productos_activos" => (int) $estadisticas["productos_activos"],

                    "productos_inactivos" => (int) $estadisticas["productos_inactivos"],

                    "total_productos" => (int) $estadisticas["total_productos"]
                ]
            );

        } catch (Throwable $e) {

            // Registrar error sin exponer detalles internos
            error_log(
                "Error al cargar Dashboard: " . $e->getMessage()
            );

            http_response_code(500);

            responder_dashboard(
                "error",
                "No se pudieron cargar las estadísticas de productos."
            );
        }

    }


    //Operacion invalida
    http_response_code(400);

    responder_dashboard(
        "error",
        "Operación no válida."
    );

?>
