<?php

require_once __DIR__ . "/../app/controllers/ProductoController.php";
require_once __DIR__ . "/../app/controllers/ClienteController.php";
require_once __DIR__ . "/../app/controllers/ProveedorController.php";
require_once __DIR__ . "/../app/controllers/VentaController.php";
require_once __DIR__ . "/../app/controllers/CompraController.php";

require_once __DIR__ . "/../app/controllers/TiendaController.php";
require_once __DIR__ . "/../app/controllers/HomeController.php";

$rutas = require_once dirname(__DIR__) . "/rutas/web.php";

$method = $_SERVER['REQUEST_METHOD'];
$ruta = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$base = '';

foreach (['/ROPASTILE/public', '/ROPASTILE%20JUNIORRR/public', '/ROPASTILE%20(JUNIOR)/public', '/ROPASTILE%20%28JUNIOR%29/public'] as $prefijo) {
    if ($ruta === $prefijo || strpos($ruta, $prefijo . '/') === 0) {
        $base = $prefijo;
        $ruta = substr($ruta, strlen($prefijo));
        break;
    }
}

if ($ruta === '' || $ruta === '/index.php') {
    $ruta = '/';
}

define('ROPA_BASE', $base);

session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'use_strict_mode' => true,
]);
$_SESSION['tienda_token'] = $_SESSION['tienda_token'] ?? bin2hex(random_bytes(32));
$enrutamiento = $rutas[$method][$ruta] ?? null;

// Ejecuta el controlador antes del HTML para permitir redirecciones.
ob_start();
if ($enrutamiento !== null) {
    [$ncontrolador, $nMetodo] = $enrutamiento;
    $controlador = new $ncontrolador();
    $controlador->$nMetodo();
} else {
    http_response_code(404);
}
$contenido = ob_get_clean();

require __DIR__ . "/index3.php";
