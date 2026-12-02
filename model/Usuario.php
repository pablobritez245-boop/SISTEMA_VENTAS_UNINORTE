
<?php

class Usuario extends Conectar
{
    
    // lista todos los usuarios activos
   
    public function get_usuarios()
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "SELECT
                    usu_id,
                    usu_nom,
                    usu_ci,
                    usu_sesion,
                    fech_crea,
                    fech_modi,
                    fech_elim,
                    est
                FROM tm_usuario
                WHERE est = 1
                ORDER BY usu_nom ASC";

        $sql = $conectar->prepare($sql);
        $sql->execute();

        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }


    
    // obtiene un usuario específico mediante su ID
    public function get_usuarios_x_id($usu_id)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "SELECT
                    usu_id,
                    usu_nom,
                    usu_ci,
                    usu_sesion
                FROM tm_usuario
                WHERE usu_id = ?
                AND est = 1";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $usu_id, PDO::PARAM_INT);
        $sql->execute();

        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    //verifica la contraseña actual del usuario antes de permitir el cambio de contraseña
    public function verificar_clave_actual($usu_id, $clave_actual)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "SELECT usu_clave
                FROM tm_usuario
                WHERE usu_id = ?
                AND est = 1
                LIMIT 1";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $usu_id, PDO::PARAM_INT);
        $sql->execute();

        $clave_guardada = $sql->fetchColumn();

        if (!$clave_guardada) {
            return false;
        }

        return password_verify(
            $clave_actual,
            $clave_guardada
        );
    }


    
    // verifica si un número de cédula ya existe en la base de datos

    public function existe_ci($usu_ci, $usu_id = null)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "SELECT COUNT(*)
                FROM tm_usuario
                WHERE usu_ci = ?";

        if ($usu_id !== null) {
            $sql .= " AND usu_id <> ?";
        }

        $consulta = $conectar->prepare($sql);

        $consulta->bindValue(1, $usu_ci, PDO::PARAM_STR);

        if ($usu_id !== null) {
            $consulta->bindValue(2, $usu_id, PDO::PARAM_INT);
        }

        $consulta->execute();

        return $consulta->fetchColumn() > 0;
    }


    
    // verifica si un nombre de usuario ya existe en la base de datos (Si la CI es cambiada pero el nombre de usuario es 
    // el mismo, no se considera como duplicado).
    
    public function existe_sesion($usu_sesion, $usu_id = null)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "SELECT COUNT(*)
                FROM tm_usuario
                WHERE usu_sesion = ?";

        if ($usu_id !== null) {
            $sql .= " AND usu_id <> ?";
        }

        $consulta = $conectar->prepare($sql);

        $consulta->bindValue(1, $usu_sesion, PDO::PARAM_STR);

        if ($usu_id !== null) {
            $consulta->bindValue(2, $usu_id, PDO::PARAM_INT);
        }

        $consulta->execute();

        return $consulta->fetchColumn() > 0;
    }


    // se registra un nuevo usuario en la base de datos
    
    public function insert_usuario(
        $usu_nom,
        $usu_ci,
        $usu_sesion,
        $usu_clave
    ) {
        $conectar = parent::conexion();
        parent::set_names();

        // Aqui se genera el hash de la contraseña
        $clave_hash = password_hash(
            $usu_clave,
            PASSWORD_DEFAULT
        );

        if ($clave_hash === false) {
            return false;
        }

        $sql = "INSERT INTO tm_usuario
                (
                    usu_nom,
                    usu_ci,
                    usu_sesion,
                    usu_clave,
                    fech_crea,
                    fech_modi,
                    fech_elim,
                    est
                )
                VALUES (?, ?, ?, ?, NOW(), NULL, NULL, 1)";

        $sql = $conectar->prepare($sql);

        $sql->bindValue(1, $usu_nom, PDO::PARAM_STR);
        $sql->bindValue(2, $usu_ci, PDO::PARAM_STR);
        $sql->bindValue(3, $usu_sesion, PDO::PARAM_STR);
        $sql->bindValue(4, $clave_hash, PDO::PARAM_STR);

        return $sql->execute();
    }


    //Se actualiza el usuario
    
    public function update_usuario(
        $usu_id,
        $usu_nom,
        $usu_ci,
        $usu_sesion,
        $usu_clave_nueva = ""
    ) {
        $conectar = parent::conexion();
        parent::set_names();

        // Si se proporciona una nueva contraseña
        if (trim($usu_clave_nueva) !== "") {

            $clave_hash = password_hash(
                $usu_clave_nueva,
                PASSWORD_DEFAULT
            );

            if ($clave_hash === false) {
                return false;
            }

            $sql = "UPDATE tm_usuario
                    SET
                        usu_nom = ?,
                        usu_ci = ?,
                        usu_sesion = ?,
                        usu_clave = ?,
                        fech_modi = NOW()
                    WHERE usu_id = ?
                    AND est = 1";

            $sql = $conectar->prepare($sql);

            $sql->bindValue(1, $usu_nom, PDO::PARAM_STR);
            $sql->bindValue(2, $usu_ci, PDO::PARAM_STR);
            $sql->bindValue(3, $usu_sesion, PDO::PARAM_STR);
            $sql->bindValue(4, $clave_hash, PDO::PARAM_STR);
            $sql->bindValue(5, $usu_id, PDO::PARAM_INT);

        } else {

            // Conservar la contraseña anterior

            $sql = "UPDATE tm_usuario
                    SET
                        usu_nom = ?,
                        usu_ci = ?,
                        usu_sesion = ?,
                        fech_modi = NOW()
                    WHERE usu_id = ?
                    AND est = 1";

            $sql = $conectar->prepare($sql);

            $sql->bindValue(1, $usu_nom, PDO::PARAM_STR);
            $sql->bindValue(2, $usu_ci, PDO::PARAM_STR);
            $sql->bindValue(3, $usu_sesion, PDO::PARAM_STR);
            $sql->bindValue(4, $usu_id, PDO::PARAM_INT);
        }

        return $sql->execute();
    }


    //La eliminacion logica de usuario
    public function delete_usuario($usu_id)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "UPDATE tm_usuario
                SET
                    est = 0,
                    fech_elim = NOW()
                WHERE usu_id = ?
                AND est = 1";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $usu_id, PDO::PARAM_INT);
        $sql->execute();

        return $sql->rowCount();
    }
}

?>
