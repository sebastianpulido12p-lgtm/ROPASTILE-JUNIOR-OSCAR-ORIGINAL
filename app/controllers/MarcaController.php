<?php

require_once __DIR__ . "/../models/Marca.php";

class MarcaController
{

    public function listarJson()
    {
        header('Content-Type: application/json; charset=utf-8');

        $modelo = new Marca();
        $datos = $modelo->getAll();

        echo json_encode($datos);
        exit;
    }
}