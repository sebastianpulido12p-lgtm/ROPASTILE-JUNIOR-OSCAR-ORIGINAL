<?php

require_once __DIR__ . "/../app/controllers/ProductoController.php";
require_once __DIR__ . "/../app/controllers/ClienteController.php";
require_once __DIR__ . "/../app/controllers/ProveedorController.php";
require_once __DIR__ . "/../app/controllers/VentaController.php";
require_once __DIR__ . "/../app/controllers/CompraController.php";

require_once __DIR__ . "/../app/controllers/TiendaController.php";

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
    echo '<p class="alert alert-warning">Ruta no encontrada.</p>';
}
$contenido = ob_get_clean();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ROPASTILE</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= ROPA_BASE ?>/css/tienda.css">
</head>
<body class="bg-body-tertiary">
    <header class="cabecera-tienda text-white">
        <div class="container-fluid ancho-tienda py-3">
            <div class="barra-tienda d-flex flex-wrap align-items-center gap-3">
                <a class="marca-tienda" href="<?= ROPA_BASE ?>/"><span class="marca-r">R</span> ROPA<span>STILE</span>  SP</span></a>
                <nav class="d-flex flex-wrap align-items-center gap-3 me-auto" aria-label="Tienda">
                    <a class="enlace-tienda" href="<?= ROPA_BASE ?>/"><i class="bi bi-house"></i> Inicio</a>
                    <a class="enlace-tienda" href="<?= ROPA_BASE ?>/#catalogo"><i class="bi bi-tags"></i> Productos</a>
                    <button class="enlace-tienda" type="button" data-bs-toggle="collapse" data-bs-target="#gestion" aria-controls="gestion" aria-expanded="false">
                        <i class="bi bi-grid"></i> Gestión <i class="bi bi-chevron-down small"></i>
                    </button>
                </nav>
                <form class="busqueda-tienda" method="GET" action="<?= ROPA_BASE ?>/#catalogo" role="search">
                    <input type="search" name="buscar" aria-label="Buscar productos" placeholder="Buscar productos…"
                           value="<?= htmlspecialchars((string) filter_input(INPUT_GET, 'buscar'), ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit" aria-label="Buscar"><i class="bi bi-search"></i></button>
                </form>
                <?php if (!empty($_SESSION['cuenta_tienda'])): ?>
                    <form method="POST" action="<?= ROPA_BASE ?>/salir">
                        <input type="hidden" name="token" value="<?= $_SESSION['tienda_token'] ?>">
                        <button class="enlace-tienda" type="submit"><i class="bi bi-person"></i> Salir</button>
                    </form>
                <?php else: ?>
                    <a class="enlace-tienda" href="<?= ROPA_BASE ?>/ingresar"><i class="bi bi-person"></i> Mi cuenta</a>
                <?php endif; ?>
            </div>
            <nav class="collapse mt-3" id="gestion" aria-label="Gestión de ROPASTILE">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <span class="small text-white-50 me-2">Listados</span>
                    <a class="btn btn-outline-light btn-sm" href="<?= ROPA_BASE ?>/productos"><i class="bi bi-tags me-1" aria-hidden="true"></i> Productos</a>
                    <a class="btn btn-outline-light btn-sm" href="<?= ROPA_BASE ?>/clientes"><i class="bi bi-people me-1" aria-hidden="true"></i> Clientes</a>
                    <a class="btn btn-outline-light btn-sm" href="<?= ROPA_BASE ?>/proveedores"><i class="bi bi-truck me-1" aria-hidden="true"></i> Proveedores</a>
                    <a class="btn btn-outline-light btn-sm" href="<?= ROPA_BASE ?>/ventas"><i class="bi bi-receipt me-1" aria-hidden="true"></i> Ventas</a>
                    <a class="btn btn-outline-light btn-sm" href="<?= ROPA_BASE ?>/compras"><i class="bi bi-cart me-1" aria-hidden="true"></i> Compras</a>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="small text-white-50 me-2">Crear</span>
                    <a class="btn btn-success btn-sm" href="<?= ROPA_BASE ?>/productos/crear">Crear producto</a>
                    <a class="btn btn-success btn-sm" href="<?= ROPA_BASE ?>/clientes/crear">Crear cliente</a>
                    <a class="btn btn-success btn-sm" href="<?= ROPA_BASE ?>/proveedores/crear">Crear proveedor</a>
                    <a class="btn btn-success btn-sm" href="<?= ROPA_BASE ?>/ventas/crear">Crear venta</a>
                    <a class="btn btn-success btn-sm" href="<?= ROPA_BASE ?>/compras/crear">Crear compra</a>
                </div>
            </nav>
        </div>
    </header>

    <main class="<?= $ruta === '/' ? 'portada-completa' : 'container py-4' ?>">
        <?= $contenido ?>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
