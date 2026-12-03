<?php

require_once __DIR__ . "/../models/descripCompra.php";

class DescripCompraController
{
    public function index()
    {
        $descripCompraModel = new DescripCompra();

        $descripCompras = $descripCompraModel->getAll();

        $descripCompra = $descripCompraModel->getById(1);

        require_once __DIR__ . "/../views/descripCompra/index.php";
    }

    public function listarJson()
    {
        header('Content-Type: application/json; charset=utf-8');

        $modelo = new DescripCompra();
        $datos = $modelo->getAll();

        echo json_encode($datos);
        exit;
    }
}