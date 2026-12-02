
<?php
    //Verificar sesion

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (
        empty($_SESSION["autenticado"]) ||
        empty($_SESSION["usu_id"])
    ) {

        http_response_code(401);

        header("Content-Type: application/json; charset=utf-8");

        echo json_encode(array(
            "status" => "error",
            "message" => "Su sesión ha expirado. Inicie sesión nuevamente."
        ));

        exit;
    }
    require_once("../config/conexion.php");
    require_once("../model/Usuario.php");

    $usuario = new Usuario();

    header("Content-Type: application/json; charset=utf-8");

    
    function respuesta_json($datos)
    {
        echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    }


// Obtener operación solicitada
$op = isset($_GET["op"]) ? $_GET["op"] : "";


switch ($op) {


    //Listar los usuarios
    case "listar":

        $datos = $usuario->get_usuarios();
        $data = array();

        foreach ($datos as $row) {

            $sub_array = array();

            $usu_id = (int) $row["usu_id"];

            $sub_array[] = htmlspecialchars(
                $row["usu_nom"],
                ENT_QUOTES,
                "UTF-8"
            );

            $sub_array[] = htmlspecialchars(
                $row["usu_ci"],
                ENT_QUOTES,
                "UTF-8"
            );

            $sub_array[] = htmlspecialchars(
                $row["usu_sesion"],
                ENT_QUOTES,
                "UTF-8"
            );

            // Botón editar
            $sub_array[] = '
                <button type="button"
                    onClick="editar(' . $usu_id . ');"
                    class="btn btn-outline-primary btn-icon">
                    <div class="fa fa-edit"></div>
                </button>';

            // Botón eliminar
            $sub_array[] = '
                <button type="button"
                    onClick="eliminar(' . $usu_id . ');"
                    class="btn btn-outline-danger btn-icon">
                    <div class="fa fa-trash"></div>
                </button>';

            $data[] = $sub_array;
        }

        $results = array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        );

        respuesta_json($results);

        break;



    //Registrar y editar usuario
    case "guardaryeditar":

        try {

            // Recibir datos del formulario
            $usu_id = trim($_POST["usu_id"] ?? "");

            $usu_nom = trim($_POST["usu_nom"] ?? "");
            $usu_ci = trim($_POST["usu_ci"] ?? "");
            $usu_sesion = trim($_POST["usu_sesion"] ?? "");

            $usu_clave = $_POST["usu_clave"] ?? "";
            $usu_clave_actual = $_POST["usu_clave_actual"] ?? "";


            // Validar campos obligatorios
            if (
                $usu_nom === "" ||
                $usu_ci === "" ||
                $usu_sesion === ""
            ) {

                respuesta_json(array(
                    "status" => "error",
                    "message" => "Complete todos los campos obligatorios."
                ));

                break;
            }

            //Registrar nuevo usuario
            if ($usu_id === "") {

                // La contraseña es obligatoria
                if (trim($usu_clave) === "") {

                    respuesta_json(array(
                        "status" => "error",
                        "message" => "La contraseña es obligatoria."
                    ));

                    break;
                }


                // Verificar CI duplicada
                if ($usuario->existe_ci($usu_ci)) {

                    respuesta_json(array(
                        "status" => "error",
                        "message" => "Esta cédula ya se encuentra registrada."
                    ));

                    break;
                }


                // Verificar nombre de sesión duplicado
                if ($usuario->existe_sesion($usu_sesion)) {

                    respuesta_json(array(
                        "status" => "error",
                        "message" => "Este nombre de usuario ya está registrado."
                    ));

                    break;
                }


                // Registrar usuario
                $resultado = $usuario->insert_usuario(
                    $usu_nom,
                    $usu_ci,
                    $usu_sesion,
                    $usu_clave
                );


            } else {
                //Actualiza el usuario existente. Se requiere la contraseña actual para confirmar la edición.
                // Validar identificador
                if (
                    !ctype_digit($usu_id) ||
                    (int) $usu_id <= 0
                ) {

                    respuesta_json(array(
                        "status" => "error",
                        "message" => "El identificador del usuario no es válido."
                    ));

                    break;
                }

                $usu_id = (int) $usu_id;


                // Solicitar contraseña actual
                if ($usu_clave_actual === "") {

                    respuesta_json(array(
                        "status" => "error",
                        "message" => "Debe ingresar la contraseña actual para confirmar la edición."
                    ));

                    break;
                }


                //  Verificar contraseña actual
                if (!$usuario->verificar_clave_actual(
                    $usu_id,
                    $usu_clave_actual
                )) {

                    respuesta_json(array(
                        "status" => "error",
                        "message" => "La contraseña actual es incorrecta. No se realizaron cambios."
                    ));

                    break;
                }


                //  Verificar CI duplicada
                if ($usuario->existe_ci($usu_ci, $usu_id)) {

                    respuesta_json(array(
                        "status" => "error",
                        "message" => "Esta cédula ya pertenece a otro usuario."
                    ));

                    break;
                }


                // Verificar nombre de sesión duplicado
                if ($usuario->existe_sesion($usu_sesion, $usu_id)) {

                    respuesta_json(array(
                        "status" => "error",
                        "message" => "Este nombre de usuario ya está registrado."
                    ));

                    break;
                }


                // Actualiza usuario. Si la contraseña está vacía, se conserva la actual.
                $resultado = $usuario->update_usuario(
                    $usu_id,
                    $usu_nom,
                    $usu_ci,
                    $usu_sesion,
                    $usu_clave
                );

            }

            //Resultado de la operación
            if ($resultado) {

                respuesta_json(array(
                    "status" => "success",
                    "message" => "El usuario se guardó correctamente."
                ));

            } else {

                respuesta_json(array(
                    "status" => "error",
                    "message" => "No se pudo guardar el usuario."
                ));

            }


        } catch (PDOException $e) {

            // Registrar el error en el log del servidor
            error_log("Error al guardar usuario: " . $e->getMessage());

            respuesta_json(array(
                "status" => "error",
                "message" => "No se pudo guardar el usuario. Verifique que la CI y el nombre de sesión no estén duplicados."
            ));

        }

        break;



    //mostrar usuario por ID para editar
    case "mostrar":

        $usu_id = $_POST["usu_id"] ?? "";

        if (
            !ctype_digit((string) $usu_id) ||
            (int) $usu_id <= 0
        ) {

            respuesta_json(array(
                "status" => "error",
                "message" => "El identificador no es válido."
            ));

            break;
        }


        $datos = $usuario->get_usuarios_x_id((int) $usu_id);


        if (is_array($datos) && count($datos) > 0) {

            $row = $datos[0];

            $output = array(
                "usu_id" => $row["usu_id"],
                "usu_nom" => $row["usu_nom"],
                "usu_ci" => $row["usu_ci"],
                "usu_sesion" => $row["usu_sesion"]
            );

            respuesta_json($output);

        } else {

            respuesta_json(array(
                "status" => "error",
                "message" => "No se encontró el usuario."
            ));

        }

        break;



    //Eliminar usuario de forma lógica
    case "eliminar":

        $usu_id = $_POST["usu_id"] ?? "";

        if (
            !ctype_digit((string) $usu_id) ||
            (int) $usu_id <= 0
        ) {

            respuesta_json(array(
                "status" => "error",
                "message" => "El identificador del usuario no es válido."
            ));

            break;
        }


        $resultado = $usuario->delete_usuario((int) $usu_id);


        if ($resultado > 0) {

            respuesta_json(array(
                "status" => "success",
                "message" => "El usuario fue eliminado correctamente."
            ));

        } else {

            respuesta_json(array(
                "status" => "error",
                "message" => "No se pudo eliminar el usuario."
            ));

        }

        break;



    //Operacion invalida
    default:

        respuesta_json(array(
            "status" => "error",
            "message" => "Operación no válida."
        ));

        break;

}

?>
