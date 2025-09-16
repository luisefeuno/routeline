<?php

require_once '../config/conexion.php'; // ✅ Se incluye correctamente el archivo de conexión
require_once "../config/funciones.php";

class Productos
{
    private $conexion;
    private $registro; // ✅ Se declara la instancia para el objeto RegistroActividad 

    public function __construct()
    {
        $this->conexion = (new Conexion())->getConexion(); // ✅ Ahora obtiene correctamente la conexión
        $this->registro = new RegistroActividad(); // ✅ Se asigna el objeto RegistroActividad a la propiedad de la clase para los logs.
    }

    public function get_producto()
    {
        try {
            $sql = "SELECT * FROM productos";  // Es una vista que contiene el nombre de las llamadas
            $stmt = $this->conexion->prepare($sql); // Se accede a la conexión correcta
            $stmt->execute();

            // 🔹 Registrar consulta de las vacaciones
        $this->registro->registrarActividad(
            'admin',
            'Productos',
            'Consulta',
            "Se consultó el listado de productos", 
            'info'
        );
        
            // Devuelvo los resultados de la consulta
            return $stmt->fetchAll(PDO::FETCH_ASSOC); // Devuelve todas las vacaciones
        
        } catch (PDOException $e) {
       
            // Registrar el error en el log
            $this->registro->registrarActividad(
                'admin',
                'Productos',
                'Error',
                "Error al obtener productos: " . $e->getMessage(),
                'error'
            );
        
            // Esto para desarrollo (puedes eliminarlo para producción)
            die("Error al mostrar las productos: " . $e->getMessage());
        
            // En producción, se recomienda registrar el error en un archivo de logs y devolver false
            /*error_log("Error al obtener productos: " . $e->getMessage()); // Registrar error
            return false; // No detener el script, manejar el error en la llamada*/
            // El error se almacena en los logs de PHP o Apache (/var/log/apache2/error.log).
        }
    }

    public function get_productoxid($idproducto)
    {
        try {
            $sql = "SELECT * FROM productos where id=?";
            $stmt = $this->conexion->prepare($sql); // Se accede a la conexión correcta
            $stmt->bindValue(1, $idproducto, PDO::PARAM_INT);
            $stmt->execute();

                // 🔹 Registrar consulta de las vacaciones
        $this->registro->registrarActividad(
            'admin',
            'Productos',
            'Consulta por id',
            "Se consultó el id de productos " . $idproducto, 
            'info'
        );

            return $resultado = $stmt->fetch(PDO::FETCH_ASSOC); // Solo devuelve un registro;
        } catch (PDOException $e) {

            // Registrar el error en el log
            $this->registro->registrarActividad(
                'admin',
                'Productos',
                'Error',
                "Error al obtener el id de productos " . $idproducto . " | " . $e->getMessage(),
                'error'
            );

            // Esto para desarrollo
            die("Error al mostrar los productos con id {$idproducto}:" . $e->getMessage());

            //En producción, se recomienda registrar el error en un archivo de logs y devolver false
            /*error_log("Error al obtener usuarios: " . $e->getMessage()); // Registrar error
            return false; // No detener el script, manejar el error en la llamada*/
            // El error se almacena en los logs de PHP o Apache (/var/log/apache2/error.log).
        }
    }

    public function get_productos_por_id_categoria($id_categoria)
    {
        try {
            $sql = "SELECT productos.*
                    FROM productos 
                    INNER JOIN categorias ON productos.categoria_id = categorias.id
                    WHERE productos.categoria_id = ?";
            
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindValue(1, $id_categoria, PDO::PARAM_INT);
            $stmt->execute();
    
            // Registrar la consulta
            $this->registro->registrarActividad(
                'admin',
                'Productos',
                'Consulta por categoría',
                "Se consultaron productos de la categoría ID: " . $id_categoria, 
                'info'
            );
    
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            // Registrar el error en el log
            $this->registro->registrarActividad(
                'admin',
                'Productos',
                'Error',
                "Error al obtener productos de la categoría " . $id_categoria . " | " . $e->getMessage(),
                'error'
            );
    
            // Para desarrollo
            die("Error al obtener productos de la categoría {$id_categoria}: " . $e->getMessage());
        }
    }

    public function delete_productoxid($idproducto)
    {
        try {
            $sql = "UPDATE productos set activo_estado=0 where id=?";
            $stmt = $this->conexion->prepare($sql); // Se accede a la conexión correcta
            $stmt->bindValue(1, $idproducto, PDO::PARAM_INT);
            $stmt->execute();

        // 🔹 Registrar consulta de los metodos
        $this->registro->registrarActividad(
            'admin',
            'Productos',
            'Desactivado el producto predeterminado',
            "Se desactivó el producto con el id de producto " . $idproducto, 
            'info'
        );

            return $stmt->rowCount() > 0; // Retorna true si se eliminó al menos un usuario, false si no existía el ID.
        } catch (PDOException $e) {

            // ACCIÓN GUARDAR PARA EL ARCHIVO DE LOGS
            // Registrar el error en el log
            $this->registro->registrarActividad(
                'admin',
                'Productos',
                'Error',
                "Error al desactivar el producto por defecto id de productos " . $idproducto . " | " . $e->getMessage(),
                'error'
            );

            // Esto para desarrollo
            die("Error al eliminar el producto con id {$idproducto}:" . $e->getMessage());
            return false;

            //En producción, se recomienda registrar el error en un archivo de logs y devolver false
            /*error_log("Error al obtener usuarios: " . $e->getMessage()); // Registrar error
            return false; // No detener el script, manejar el error en la llamada*/
            // El error se almacena en los logs de PHP o Apache (/var/log/apache2/error.log).
        }
    }

    public function activar_productoxid($idproducto)
    {
        try {
            $sql = "UPDATE productos set activo_estado=1 where id=?";
            $stmt = $this->conexion->prepare($sql); // Se accede a la conexión correcta
            $stmt->bindValue(1, $idproducto, PDO::PARAM_INT);
            $stmt->execute();

               // 🔹 Registrar consulta de las vacaciones
        $this->registro->registrarActividad(
            'admin',
            'Productos',
            'Activado el producto por defecto',
            "Se activó el producto por defecto de el producto con el id de producto " . $idproducto, 
            'info'
        );

            // return $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC); // Devuelve el resultado de un solo usuario (fetch)
            return $stmt->rowCount() > 0; // Retorna true si se eliminó al menos un usuario, false si no existía el ID.
        } catch (PDOException $e) {

             // Registrar el error en el log
             $this->registro->registrarActividad(
                'admin',
                'Productos',
                'Error',
                "Error al activar el id de productos por defecto " . $idproducto . " | " . $e->getMessage(),
                'error'
            );

            // Esto para desarrollo
            die("Error al activar el producto del id de producto por defecto {$idproducto}:" . $e->getMessage());
            return false;

            //En producción, se recomienda registrar el error en un archivo de logs y devolver false
            /*error_log("Error al obtener usuarios: " . $e->getMessage()); // Registrar error
            return false; // No detener el script, manejar el error en la llamada*/
            // El error se almacena en los logs de PHP o Apache (/var/log/apache2/error.log).
        }
    }

    public function insert_producto($nombre, $categoria_id)
{
    try {
        $sql = "INSERT INTO productos (nombre, categoria_id) VALUES (?, ?)";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bindValue(1, $nombre, PDO::PARAM_STR);
        $stmt->bindValue(2, $categoria_id, PDO::PARAM_INT);
        $stmt->execute();
        $idInsert = $this->conexion->lastInsertId();

        $this->registro->registrarActividad(
            'admin',
            'Productos',
            'Insertado el producto',
            "Se insertó el producto con el id de productos " . $idInsert, 
            'info'
        );

        return $idInsert; // Cambiado de true a $idInsert
    } catch (PDOException $e) {
        $this->registro->registrarActividad(
            'admin',
            'Productos',
            'Error',
            "Error al insertar el producto: ". $e->getMessage(),
            'error'
        );
        throw $e; // Cambiado de die() a throw
    }
}

    public function update_producto($idproducto, $nombre, $categoria_id)
{
    try {
        $sql = "UPDATE productos SET nombre = ?, categoria_id = ? WHERE id = ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bindValue(1, $nombre, PDO::PARAM_STR);
        $stmt->bindValue(2, $categoria_id, PDO::PARAM_INT);
        $stmt->bindValue(3, $idproducto, PDO::PARAM_INT);
        $stmt->execute();

        $this->registro->registrarActividad(
            'admin',
            'Productos',
            'Actualizado el producto',
            "Se actualizó el producto con el id de productos " . $idproducto, 
            'info'
        );

        return true;
    } catch (PDOException $e) {
        $this->registro->registrarActividad(
            'admin',
            'Productos',
            'Error',
            "Error al actualizar el producto: ". $e->getMessage(),
            'error'
        );
        die("Error al hacer update al producto: " . $e->getMessage());
    }
  }
}
