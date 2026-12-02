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
require_once("../model/Producto.php");

$producto = new Producto();

switch ($_GET["op"]) {

    case "listar":
        $datos = $producto->get_product();

        $data = array();

        foreach ($datos as $row) {
            $sub_array = array();

            $sub_array[] = $row["prod_nom"];
            $sub_array[] = '<button type="button" onClick="editar(' . $row["prod_id"] . ');" id="' . $row["prod_id"] . '" class="btn btn-outline-primary btn-icon"><div class="fa fa-edit"></div></button>';
            $sub_array[] = '<button type="button" onClick="eliminar(' . $row["prod_id"] . ');" id="' . $row["prod_id"] . '" class="btn btn-outline-danger btn-icon"><div class="fa fa-trash"></div></button>';

            $data[] = $sub_array;
        }

        $results = array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        );

        echo json_encode($results);

        break;

    case "guardaryeditar":
        $datos = $producto->get_producto_x_id($_POST["prod_id"]);
        if (empty($_POST["prod_id"])) {
            if (is_array($datos) == true and count($datos) == 0) {
                $producto->insert_product($_POST["prod_nom"]);
            }
        } else {
            $producto->update_product($_POST["prod_id"], $_POST["prod_nom"]);
        }
        break;

    case "mostrar":

        header("Content-Type: application/json; charset=utf-8");

        // Recibimos el ID del producto
        $prod_id = isset($_POST["prod_id"])
            ? (int) $_POST["prod_id"]
            : 0;

        // Validamos el identificador
        if ($prod_id <= 0) {
            echo json_encode(array(
                "error" => "El identificador del producto no es válido."
            ));

            break;
        }

        // Consultamos el producto en el modelo
        $datos = $producto->get_producto_x_id($prod_id);

        // Verificamos si existe el producto
        if (is_array($datos) && count($datos) > 0) {

            $row = $datos[0];

            $output = array(
                "prod_id" => $row["prod_id"],
                "prod_nom" => $row["prod_nom"]
            );

        } else {

            $output = array(
                "error" => "No se encontró el producto."
            );
        }

        // Devolvemos los datos en formato JSON
        echo json_encode($output, JSON_UNESCAPED_UNICODE);

        break;

    case "eliminar":
        $producto->delete_product($_POST["prod_id"]);
        break;
}