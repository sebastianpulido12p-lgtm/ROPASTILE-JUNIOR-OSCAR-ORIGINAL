<?php

require_once __DIR__ . "/../app/controllers/TiendaController.php";
require_once __DIR__ . "/../app/controllers/ProductoController.php";
require_once __DIR__ . "/../app/controllers/ClienteController.php";
require_once __DIR__ . "/../app/controllers/ProveedorController.php";
require_once __DIR__ . "/../app/controllers/VentaController.php";
require_once __DIR__ . "/../app/controllers/CompraController.php";
require_once __DIR__ . "/../app/controllers/MarcaController.php";
require_once __DIR__ . "/../app/controllers/TipoProductoController.php";
require_once __DIR__ . "/../app/controllers/tipoPagoController.php";
require_once __DIR__ . "/../app/controllers/tipoDocumentoController.php";
require_once __DIR__ . "/../app/controllers/descripVentaController.php";
require_once __DIR__ . "/../app/controllers/descripCompraController.php";

$rutas = [

    "GET" => [

        // TIENDA
        "/" => ["TiendaController", "inicio"],
        "/comprar" => ["TiendaController", "comprar"],
        "/ingresar" => ["TiendaController", "ingresar"],
        "/registro" => ["TiendaController", "registro"],

        // LISTADOS JSON
        "/api/productos" => ["ProductoController", "listarJson"],
        "/api/clientes" => ["ClienteController", "listarJson"],
        "/api/proveedores" => ["ProveedorController", "listarJson"],
        "/api/ventas" => ["VentaController", "listarJson"],
        "/api/compras" => ["CompraController", "listarJson"],
        "/api/marcas" => ["MarcaController", "listarJson"],
        "/api/tipos-producto" => ["TipoProductoController", "listarJson"],
        "/api/tipos-pago" => ["TipoPagoController", "listarJson"],
        "/api/tipos-documento" => ["TipoDocumentoController", "listarJson"],
        "/api/detalles-venta" => ["DescripVentaController", "listarJson"],
        "/api/detalles-compra" => ["DescripCompraController", "listarJson"],

        // PRODUCTOS
        "/productos" => ["ProductoController", "index"],
        "/productos/crear" => ["ProductoController", "crear"],
        "/productos/editar" => ["ProductoController", "editar"],
        "/productos/eliminar" => ["ProductoController", "eliminar"],

        // CLIENTES
        "/clientes" => ["ClienteController", "index"],
        "/clientes/crear" => ["ClienteController", "crear"],
        "/clientes/editar" => ["ClienteController", "editar"],
        "/clientes/eliminar" => ["ClienteController", "eliminar"],

        // PROVEEDORES
        "/proveedores" => ["ProveedorController", "index"],
        "/proveedores/crear" => ["ProveedorController", "crear"],
        "/proveedores/editar" => ["ProveedorController", "editar"],
        "/proveedores/eliminar" => ["ProveedorController", "eliminar"],

        // VENTAS
        "/ventas" => ["VentaController", "index"],
        "/ventas/crear" => ["VentaController", "crear"],
        "/ventas/editar" => ["VentaController", "editar"],

        // COMPRAS
        "/compras" => ["CompraController", "index"],
        "/compras/crear" => ["CompraController", "crear"],
        "/compras/editar" => ["CompraController", "editar"]

    ],

    "POST" => [

        // TIENDA
        "/ingresar" => ["TiendaController", "ingresar"],
        "/registro" => ["TiendaController", "registro"],
        "/salir" => ["TiendaController", "salir"],

        // PRODUCTOS
        "/productos/crear" => ["ProductoController", "guardar"],
        "/productos/actualizar" => ["ProductoController", "actualizar"],
        "/productos/eliminar" => ["ProductoController", "eliminar"],

        // CLIENTES
        "/clientes/crear" => ["ClienteController", "guardar"],
        "/clientes/actualizar" => ["ClienteController", "actualizar"],
        "/clientes/eliminar" => ["ClienteController", "eliminar"],

        // PROVEEDORES
        "/proveedores/crear" => ["ProveedorController", "guardar"],
        "/proveedores/actualizar" => ["ProveedorController", "actualizar"],
        "/proveedores/eliminar" => ["ProveedorController", "eliminar"],

        // VENTAS
        "/ventas/crear" => ["VentaController", "guardar"],
        "/ventas/actualizar" => ["VentaController", "actualizar"],
        "/ventas/eliminar" => ["VentaController", "eliminar"],

        // COMPRAS
        "/compras/crear" => ["CompraController", "guardar"],
        "/compras/actualizar" => ["CompraController", "actualizar"],
        "/compras/eliminar" => ["CompraController", "eliminar"]

    ]

];

return $rutas;