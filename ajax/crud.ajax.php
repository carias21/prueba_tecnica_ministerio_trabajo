<?php


require_once '../controladores/crud.controlador.php';

require_once '../modelos/crud.modelo.php';



class AjaxVehiculos
{

    static public function ajaxListarVehiculos()
    {
        $listarVehiculos = ControladorVehiculos::ctrListarVehiculos();
        echo json_encode($listarVehiculos, JSON_UNESCAPED_UNICODE);
    }

    static public function ajaxGuardarVehiculo($tipo, $marca, $modelo, $detalles, $precio_venta)
    {
        // Pasamos los parámetros al controlador
        $guardarVehiculo = ControladorVehiculos::ctrGuardarVehiculo($tipo, $marca, $modelo, $detalles, $precio_venta);
        echo json_encode($guardarVehiculo, JSON_UNESCAPED_UNICODE);
    }
}




if (isset($_POST['accion']) && $_POST['accion'] == 'listarVehiculos') {
    $listarVehiculos = new AjaxVehiculos();
    $listarVehiculos->ajaxListarVehiculos();
}else if (isset($_POST['accion']) && $_POST['accion'] == 'agregarVehiculo') { // corregido nombre
    $guardarVehiculo = new AjaxVehiculos();
    $guardarVehiculo->ajaxGuardarVehiculo(
        $_POST["tipo_vehiculo"],
        $_POST["marca"],
        $_POST["modelo"],
        $_POST["detalles"],
        $_POST["precio_venta"]
    );
}