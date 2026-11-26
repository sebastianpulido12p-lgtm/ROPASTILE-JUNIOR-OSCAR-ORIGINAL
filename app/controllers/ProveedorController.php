<?php

require_once __DIR__ . "/../models/Proveedor.php";

class ProveedorController
{
    public function index()
    {
        $proveedorModel = new Proveedor();

        $proveedores = $proveedorModel->getAll();

        $proveedor = $proveedorModel->getById(1);

        require_once __DIR__ . "/../views/proveedores/index.php";
    }

    public function guardar()
    {
    $nombre = $_POST['nombre'];
    $documento = $_POST['documento'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];
    $ciudad = $_POST['ciudad'];

    $proveedorModel = new Proveedor();
    $resultado = $proveedorModel->guardar($nombre, $documento, $telefono, $correo, $ciudad);

    if ($resultado) {
        echo "Proveedor guardado correctamente.";
        $this->index();
    } else {
        echo "Error al guardar el proveedor.";
    }
    }

    
    public function crear()
    {
        require_once __DIR__ . "/../views/proveedores/crear.php";
    }


    public function editar()
    {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    $modeloProveedor = new Proveedor();

    $proveedor = $modeloProveedor->getById($id);

    require_once __DIR__ . "/../views/proveedores/editar.php";
    }


public function actualizar()
{
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $documento = $_POST['documento'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];
    $ciudad = $_POST['ciudad'];

    $proveedorModel = new Proveedor();

    $resultado = $proveedorModel->actualizar(
        $id,
        $nombre,
        $documento,
        $telefono,
        $correo,
        $ciudad
    );

    if ($resultado) {
        echo "Proveedor actualizado correctamente.";
        $this->index();
    } else {
        echo "Error al actualizar el proveedor.";
    }
}

public function eliminar()
{
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if ($id) {
        $proveedorModel = new Proveedor();

        $resultado = $proveedorModel->eliminar($id);

        if ($resultado) {
            echo "Proveedor eliminado correctamente.";
        } else {
            echo "Error al eliminar el proveedor.";
        }
    } else {
        echo "ID de proveedor no válido.";
    }

    $this->index();
}

    public function listarJson()
    {
        header('Content-Type: application/json; charset=utf-8');

        $modelo = new Proveedor();
        $datos = $modelo->getAll();

        echo json_encode($datos);
        exit;
    }
}