<?php

require_once __DIR__ . "/../models/tipoDocumento.php";

class TipoDocumentoController
{
    public function index()
    {
        $tipoDocumentoModel = new TipoDocumento();

        $tipoDocumentos = $tipoDocumentoModel->getAll();

        $tipoDocumento = $tipoDocumentoModel->getById(1);
    }

    public function listarJson()
    {
        header('Content-Type: application/json; charset=utf-8');

        $modelo = new TipoDocumento();
        $datos = $modelo->getAll();

        echo json_encode($datos);
        exit;
    }
}