<?php

include_once 'conexion.php';



class ModeloVehiculos
{





    static public function mdlListarVehiculos()
    {

        try {
            $conexion = Conexion::conectar();
            $stmt = $conexion->prepare('SELECT id, tipo_vehiculo, marca, modelo, detalles, precio_venta,  "" AS opciones  from vehiculos ');

            $stmt->execute();

            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error en la consulta: " . $e->getMessage());
            return false;
        } catch (Exception $e) {
            error_log("Error: " . $e->getMessage());
            return false;
        } finally {
            if (isset($stmt)) {
                $stmt = null;
            }
            if (isset($conexion)) {
                $conexion = null;
            }
        }
    }


static public function mdlGuardarVehiculo($tipo, $marca, $modelo, $detalles, $precio_venta)
{
    try {
        $conexion = Conexion::conectar();
        $stmt = $conexion->prepare('INSERT INTO vehiculos (tipo_vehiculo, marca, modelo, detalles, precio_venta) 
                                    VALUES (:tipoVehiculo, :marcaVehiculo, :modeloVehiculo, :detalles, :precio_venta)');

        $stmt->bindParam(":tipoVehiculo", $tipo, PDO::PARAM_STR);
        $stmt->bindParam(":marcaVehiculo", $marca, PDO::PARAM_STR);
        $stmt->bindParam(":modeloVehiculo", $modelo, PDO::PARAM_STR);
        $stmt->bindParam(":detalles", $detalles, PDO::PARAM_STR);
        $stmt->bindParam(":precio_venta", $precio_venta, PDO::PARAM_STR);

        if ($stmt->execute()) {
            return "ok";
        } else {
            return "error";
        }

    } catch (PDOException $e) {
        error_log("Error en la consulta: " . $e->getMessage());
        return false;
    } catch (Exception $e) {
        error_log("Error: " . $e->getMessage());
        return false;
    } finally {
        if (isset($stmt)) $stmt = null;
        if (isset($conexion)) $conexion = null;
    }
}

}
