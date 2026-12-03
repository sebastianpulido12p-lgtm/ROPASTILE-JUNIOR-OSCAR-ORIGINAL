<?php

require_once __DIR__ . "/../models/TipoProducto.php";

class TipoProductoController
{

    public function listarJson()
    {
        header('Content-Type: application/json; charset=utf-8');

        $modelo = new TipoProducto();
        $datos = $modelo->getAll();

        echo json_encode($datos);
        exit;
    }
}