<?php

require_once __DIR__ . "/../models/TipoPago.php";

class TipoPagoController
{
    public function index()
    {
        $tipoPagoModel = new TipoPago();

        $tipoPagos = $tipoPagoModel->getAll();

        $tipoPago = $tipoPagoModel->getById(1);
    }

    public function listarJson()
    {
        header('Content-Type: application/json; charset=utf-8');

        $modelo = new TipoPago();
        $datos = $modelo->getAll();

        echo json_encode($datos);
        exit;
    }
}