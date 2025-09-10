<?php


class ControladorVehiculos
{

    static public function ctrListarVehiculos()
    {
        $listarVehiculos = ModeloVehiculos::mdlListarVehiculos();
        return $listarVehiculos;
    }


        static public function ctrGuardarVehiculo($tipo, $marca, $modelo, $detalles, $precio_venta)
    {
        $guardarVehiculo = ModeloVehiculos::mdlGuardarVehiculo($tipo, $marca, $modelo, $detalles, $precio_venta);
        return $guardarVehiculo;
    }



}
