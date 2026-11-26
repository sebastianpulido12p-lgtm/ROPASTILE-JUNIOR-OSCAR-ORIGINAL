<?php

require_once __DIR__ . "/../models/Venta.php";

class VentaController
{
    public function index()
    {
        $ventaModel = new Venta();

        $ventas = $ventaModel->getAll();

        $venta = $ventaModel->getById(1);

        require_once __DIR__ . "/../views/ventas/index.php";
    }

    public function guardar()
    {
        $fecha = $_POST['fecha'];
        $cliente = $_POST['cliente'];
        $tipoPago = $_POST['tipoPago'];

        $ventaModel = new Venta();
        $resultado = $ventaModel->guardar($fecha, $cliente, $tipoPago);

        if ($resultado) {
            echo "Venta guardada correctamente.";
            $this->index();
        } else {
            echo "Error al guardar la venta.";
        }
    }
    

    public function crear()
    {
        require_once __DIR__ . "/../views/ventas/crear.php";
    }

    public function editar()
    {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    $modeloVenta = new Venta();

    $venta = $modeloVenta->getById($id);

    require_once __DIR__ . "/../views/ventas/editar.php";
   
    }


        public function actualizar()
    {
        $id = $_POST['id'];
        $fecha = $_POST['fecha'];
        $cliente = $_POST['cliente'];
        $tipoPago = $_POST['tipoPago'];

        $ventaModel = new Venta();

        $resultado = $ventaModel->actualizar(
            $id,
            $fecha,
            $cliente,
            $tipoPago
        );

        if ($resultado) {
            echo "Venta actualizada correctamente.";
            $this->index();
        } else {
            echo "Error al actualizar la venta.";
        }
    }

    public function eliminar()
    {
        $id = $_POST['id'];

        $ventaModel = new Venta();

        $resultado = $ventaModel->eliminar($id);

        if ($resultado) {
            echo "Venta eliminada correctamente.";
            $this->index();
        } else {
            echo "Error al eliminar la venta.";
        }
    }

    public function listarJson()
    {
        header('Content-Type: application/json; charset=utf-8');

        $modelo = new Venta();
        $datos = $modelo->getAll();

        echo json_encode($datos);
        exit;
    }
}