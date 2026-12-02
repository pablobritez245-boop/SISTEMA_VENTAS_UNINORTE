
<?php

class Login extends Conectar
{
    //Obtener el nombre de usuario y la contraseña del usuario activo (est = 1) por su nombre de usuario.
    public function get_usuario_por_sesion($usu_sesion)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "SELECT
                    usu_id,
                    usu_nom,
                    usu_sesion,
                    usu_clave
                FROM tm_usuario
                WHERE usu_sesion = ?
                AND est = 1
                LIMIT 1";

        $sql = $conectar->prepare($sql);

        $sql->bindValue(
            1,
            trim($usu_sesion),
            PDO::PARAM_STR
        );

        $sql->execute();

        return $sql->fetch(PDO::FETCH_ASSOC);
    }
}

?>
