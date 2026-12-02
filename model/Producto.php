<?php

// La clase Producto hereda las funciones de la clase Conectar
class Producto extends Conectar
{
    // Obtiene todos los productos de la base de datos
    public function get_product()
    {
        // Establece la conexión con la base de datos
        $conectar = parent::conexion();

        // Configura la codificación de caracteres
        parent::set_names();

        // Consulta SQL para obtener todos los productos
        $sql = "SELECT * FROM tm_producto WHERE est = 1";

        // Prepara la consulta SQL
        $sql = $conectar->prepare($sql);

        // Ejecuta la consulta
        $sql->execute();

        // Obtiene y retorna todos los registros encontrados
        $resultado = $sql->fetchAll();

        return $resultado;
    }

    // Obtiene un producto específico mediante su ID
    public function get_producto_x_id($prod_id)
    {
        // Establece la conexión con la base de datos
        $conectar = parent::conexion();

        // Configura la codificación de caracteres
        parent::set_names();

        // Consulta SQL utilizando un parámetro
        $sql = "SELECT * FROM tm_producto WHERE prod_id = ?";

        // Prepara la consulta
        $sql = $conectar->prepare($sql);

        // Asigna el ID recibido al parámetro de la consulta
        $sql->bindValue(1, $prod_id);

        // Ejecuta la consulta
        $sql->execute();

        // Obtiene y retorna el resultado
        $resultado = $sql->fetchAll();

        return $resultado;
    }

    // Elimina un producto según su ID
    public function delete_product($prod_id)
    {
        // Establece la conexión con la base de datos
        $conectar = parent::conexion();

        // Configura la codificación de caracteres
        parent::set_names();

        // Consulta SQL para eliminar el producto
        $sql = "UPDATE tm_producto
                SET
                    est = 0,
                    fech_elim = now()
                WHERE
                    prod_id = ?";

        // Prepara la consulta
        $sql = $conectar->prepare($sql);

        // Asigna el ID del producto al parámetro
        $sql->bindValue(1, $prod_id);

        // Ejecuta la consulta
        $sql->execute();

        // Obtiene el resultado de la operación
        $resultado = $sql->fetchAll();

        return $resultado;
    }


    // Inserta un nuevo producto
    public function insert_product($prod_nom)
    {
        // Establece la conexión con la base de datos
        $conectar = parent::conexion();

        // Configura la codificación de caracteres
        parent::set_names();

        // Consulta SQL para insertar un producto
        $sql = "INSERT INTO tm_producto
                (prod_id, prod_nom, fech_crea, fech_modi, fech_elim, est)
                VALUES (NULL, ?, now(), NULL, NULL, 1)";

        // Prepara la consulta
        $sql = $conectar->prepare($sql);

        // Asigna el nombre del producto al parámetro
        $sql->bindValue(1, $prod_nom);

        // Ejecuta la consulta
        $sql->execute();

        // Obtiene el resultado de la operación
        $resultado = $sql->fetchAll();

        return $resultado;
    }

    // Actualiza el nombre de un producto existente
    public function update_product($prod_id, $prod_nom)
    {
        // Establece la conexión con la base de datos
        $conectar = parent::conexion();

        // Configura la codificación de caracteres
        parent::set_names();

        // Consulta SQL para actualizar el producto
        $sql = "UPDATE tm_producto
                SET
                    prod_nom = ?,
                    fech_modi = NOW()
                WHERE
                    prod_id = ?
                    AND est = 1";

        // Prepara la consulta
        $sql = $conectar->prepare($sql);

        // Asigna los valores
        $sql->bindValue(1, $prod_nom, PDO::PARAM_STR);
        $sql->bindValue(2, $prod_id, PDO::PARAM_INT);

        // Ejecuta la actualización
        return $sql->execute();
    }

    
    // Las estadisticas de productos para nuestro dashboard 
   
    public function get_estadisticas_productos()
    {
        // Conexión a la base de datos
        $conectar = parent::conexion();

        // Configurar codificación
        parent::set_names();

        // Consulta de estadísticas
        $sql = "SELECT
                    COUNT(*) AS total_productos,

                    COALESCE(
                        SUM(CASE WHEN est = 1 THEN 1 ELSE 0 END), 0
                    ) AS productos_activos,

                    COALESCE(
                        SUM(CASE WHEN est = 0 THEN 1 ELSE 0 END), 0
                    ) AS productos_inactivos

                FROM tm_producto";

        // Preparar consulta
        $consulta = $conectar->prepare($sql);

        // Ejecutar consulta
        $consulta->execute();

        // Retornar resultados
        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

}