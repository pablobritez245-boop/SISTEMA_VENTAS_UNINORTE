
<?php

require_once("../config/conexion.php");
require_once("../model/Login.php");

    // Iniciar sesión
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Respuesta JSON
    header("Content-Type: application/json; charset=utf-8");

    $op = $_GET["op"] ?? "";


    //Cerrar sesion
    if ($op === "logout") {

        // Eliminar todas las variables de sesión
        $_SESSION = [];

        // Eliminar la cookie de sesión del navegador
        if (ini_get("session.use_cookies")) {

            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                "",
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        // Destruir la sesión
        session_destroy();

        // Evitar que se reutilice una página privada almacenada
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Pragma: no-cache");

        // Regresar al Login
        header("Location: ../view/login/index.php");
        exit;
    }


    
    header("Content-Type: application/json; charset=utf-8");

    $login = new Login();

    //Iniciar sesión
    if ($op === "login") {

        try {

            // Recibir credenciales
            $usu_sesion = trim($_POST["usu_sesion"] ?? "");
            $usu_clave = $_POST["usu_clave"] ?? "";

            // Validar campos
            if ($usu_sesion === "" || $usu_clave === "") {

                echo json_encode(array(
                    "status" => "error",
                    "message" => "Ingrese su usuario y contraseña."
                ));

                exit;
            }

            // Buscar usuario activo
            $datos = $login->get_usuario_por_sesion($usu_sesion);

            // Verificar existencia y contraseña
            if (
                !$datos ||
                !password_verify($usu_clave, $datos["usu_clave"])
            ) {

                echo json_encode(array(
                    "status" => "error",
                    "message" => "Usuario o contraseña incorrectos."
                ));

                exit;
            }

            // Regenerar identificador de sesión
            session_regenerate_id(true);

            // Guardar información del usuario
            $_SESSION["usu_id"] = (int) $datos["usu_id"];
            $_SESSION["usu_nom"] = $datos["usu_nom"];
            $_SESSION["usu_sesion"] = $datos["usu_sesion"];

            // Marcar usuario autenticado
            $_SESSION["autenticado"] = true;

            // Respuesta exitosa
            echo json_encode(array(
                "status" => "success",
                "message" => "Inicio de sesión correcto.",
                "redirect" => "../../view/HOME/"
            ), JSON_UNESCAPED_UNICODE);

            exit;

        } catch (PDOException $e) {

            error_log("Error en Login: " . $e->getMessage());

            http_response_code(500);

            echo json_encode(array(
                "status" => "error",
                "message" => "Ocurrió un error al intentar iniciar sesión."
            ));

            exit;
        }

    }


//operación no válida
echo json_encode(array(
    "status" => "error",
    "message" => "Operación no válida."
));

?>
