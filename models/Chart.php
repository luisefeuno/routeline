<?php

require_once '../config/conexion.php'; // ✅ Se incluye correctamente el archivo de conexión
require_once '../config/funciones.php'; // ✅ Se incluye correctamente el archivo de conexión

class ChartModel
{

    private $conexion;
    private $registro; // ✅ Se declara la instancia para el objeto RegistroActividad 

    public function __construct()
    {
        $this->conexion = (new Conexion())->getConexion(); // ✅ Ahora obtiene correctamente la conexión
        $this->registro = new RegistroActividad(); // ✅ Se asigna el objeto RegistroActividad a la propiedad de la clase para los logs.
    }

    public function getLlamadasxcomercial()
    {
        try {

            /* 
                $sql = "select id_comercial_asignado as comercialid, nombre_comercial as nombrecomercial, count(id_llamada) as c_llamadas_total from llamadas_con_comerciales_y_metodos 
                group by comercialid, nombrecomercial";  //Saca el numero de llamadas por comercial que tiene en la tabla c_llamadas
            */

            $sql = "SELECT 
                        l.id_comercial_asignado AS comercialid, 
                        (SELECT c.nombre FROM comerciales c WHERE c.id_comercial = l.id_comercial_asignado) AS nombrecomercial, 
                        COUNT(l.id_llamada) AS c_llamadas_total 
                    FROM llamadas l 
                    GROUP BY comercialid, nombrecomercial";  //Saca el número de llamadas por comercial que tiene en la tabla c_llamadas

            $stmt = $this->conexion->query($sql); // Se accede a la conexión correcta
            return $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC); // Devuelve todos los usuarios

        } catch (PDOException $e) {
            // Esto para desarrollo
            //die("Error al mostrar los productos: " . $e->getMessage());

            $this->registro->registrarActividad(
                'admin',
                'CHART',
                'getLlamadasxcomercial',
                "Error al ejecutar el gráfico: " . $e->getMessage(),
                "error"
            );

            //En producción, se recomienda registrar el error en un archivo de logs y devolver false
            /*error_log("Error al obtener usuarios: " . $e->getMessage()); // Registrar error
            return false; // No detener el script, manejar el error en la llamada*/
            // El error se almacena en los logs de PHP o Apache (/var/log/apache2/error.log).
        }
    }


    public function getLlamadasxmesxcomercial($mes, $año, $idComercial = null)
    {
        try {

            /* 
            PARTE DE VISTA QUITADA, Y AHORA SE AÑADE EN LA SQL
            EL EMULATE PREPARES ELIMINADO TOTALMENTE DEL MÉTODO
             $sql = "SELECT 
                    id_comercial_asignado AS comercialid, 
                    nombre_comercial AS nombrecomercial, 
                    MONTH(fecha_recepcion) AS mesFecha, 
                    COUNT(*) AS mes_fecha 
                FROM llamadas_con_comerciales_y_metodos 
                WHERE MONTH(fecha_recepcion) = ? 
                AND YEAR(fecha_recepcion) = ?";

        if ($idComercial !== null) {
            $sql .= " AND id_comercial_asignado = ?";
        }

        $sql .= " GROUP BY comercialid, nombrecomercial, mesFecha 
                  ORDER BY comercialid, mesFecha";
            */


            $sql = "SELECT 
                        l.id_comercial_asignado AS comercialid,
                        (SELECT c.nombre FROM comerciales c WHERE c.id_comercial = l.id_comercial_asignado) AS nombrecomercial,
                        MONTH(l.fecha_recepcion) AS mesFecha,
                        COUNT(*) AS mes_fecha
                    FROM llamadas l
                    WHERE MONTH(l.fecha_recepcion) = $mes
                    AND YEAR(l.fecha_recepcion) = $año";

            if ($idComercial !== null) {
                $sql .= " AND l.id_comercial_asignado = $idComercial";
            }

            $sql .= " GROUP BY comercialid, nombrecomercial, mesFecha
                    ORDER BY comercialid, mesFecha";

            $stmt = $this->conexion->query($sql);

            $this->registro->registrarActividad(
                'admin',
                'CHART',
                'getLlamadasxmesxcomercial',
                "Se consultaron las llamadas del mes $mes de $año" . ($idComercial ? " para comercial $idComercial" : ""),
                'info'
            );

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            $this->registro->registrarActividad(
                'admin',
                'CHART',
                'getLlamadasxmesxcomercial',
                "Error al obtener llamadas del mes $mes de $año: " . $e->getMessage(),
                'error'
            );
            die("Error al mostrar llamadas de {$mes}/{$año}: " . $e->getMessage());
        }
    }

    public function getLlamadasxmesxcomercialxestado($mes, $año, $estado, $idComercial = null)
    {
        try {
            $estado = addslashes($estado);

            /* 
            ANTES LO USABA CON VISTA
             $sql = "SELECT 
                    id_comercial_asignado AS comercialid, 
                    nombre_comercial AS nombrecomercial, 
                    MONTH(fecha_recepcion) AS mesFecha, 
                    COUNT(*) AS mes_fecha 
                FROM llamadas_con_comerciales_y_metodos 
                WHERE MONTH(fecha_recepcion) = :mes 
                AND YEAR(fecha_recepcion) = :anio 
                AND descripcion_estado = :estado";

        if ($idComercial !== null) {
            $sql .= " AND id_comercial_asignado = :idComercial";
        }

        $sql .= " GROUP BY comercialid, nombrecomercial, mesFecha 
                  ORDER BY mes_fecha DESC";
            */

            $sql = "SELECT 
                        l.id_comercial_asignado AS comercialid, 
                        (SELECT c.nombre FROM comerciales c WHERE c.id_comercial = l.id_comercial_asignado) AS nombrecomercial, 
                        MONTH(l.fecha_recepcion) AS mesFecha, 
                        COUNT(*) AS mes_fecha 
                    FROM llamadas l
                    WHERE MONTH(l.fecha_recepcion) = $mes 
                    AND YEAR(l.fecha_recepcion) = $año 
                    AND (
                        SELECT e.desc_estado 
                        FROM estados_llamada e 
                        WHERE e.id_estado = l.estado
                    ) = '$estado'";

            if ($idComercial !== null) {
                $sql .= " AND l.id_comercial_asignado = $idComercial";
            }

            $sql .= " GROUP BY comercialid, nombrecomercial, mesFecha 
                    ORDER BY mes_fecha DESC";

            $stmt = $this->conexion->query($sql);
            $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (empty($resultados)) {
                return [['mes_fecha' => 0]];
            }

            return $resultados;

        } catch (PDOException $e) {
            $this->registro->registrarActividad(
                'admin',
                'CHART',
                'getLlamadasxmesxcomercialxestado',
                "Error al obtener llamadas del mes $mes de $año (estado: $estado): " . $e->getMessage(),
                'error'
            );

            return false;
        }
    }




} // Fin de la clase ChartModel
