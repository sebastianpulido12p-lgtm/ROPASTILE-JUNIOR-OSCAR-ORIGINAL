<?php
$categorias = [
    'camisetas' => ['Camisetas', 'person-arms-up', 'camiset|remer|polo|top'],
    'pantalonetas' => ['Pantalonetas', 'scissors', 'pantaloneta|short|bermuda'],
    'busos' => ['Busos', 'person-bounding-box', 'buso|buzo|sudadera|hoodie|chaqueta'],
    'calzado' => ['Calzado', 'activity', 'tenis|zapat|calzado'],
    'accesorios' => ['Accesorios', 'bag', 'malet|gorra|accesorio|mochila'],
    'entrenamiento' => ['Entrenamiento', 'lightning-charge', 'conjunto|entrenamiento|jogger'],
];
$fotos = [
    ['camisetas', 'Camiseta negra', 'camiseta-negra.webp'],
    ['pantalonetas', 'Pantaloneta negra', 'pantaloneta-negra.png'],
    ['calzado', 'Tenis blancos y verdes', 'tenis-blancos.png'],
    ['busos', 'Buso negro con verde', 'buso-negro-verde.webp'],
    ['accesorios', 'Maletín deportivo', 'maletin-negro-verde.webp'],
    ['camisetas', 'Camiseta verde', 'camiseta-verde.png'],
    ['pantalonetas', 'Pantaloneta verde', 'pantaloneta-verde.png'],
    ['calzado', 'Tenis negros', 'tenis-negros.png'],
    ['accesorios', 'Gorra negra con verde neón', 'gorra-negra-verde-neon.png'],
    ['entrenamiento', 'Conjunto deportivo', 'conjunto-deportivo.png'],
    ['entrenamiento', 'Jogger negro', 'jogger-negro.png'],
    ['accesorios', 'Mochila negra con verde neón', 'mochila-negra-verde-neon.png'],
    ['calzado', 'Tenis blancos con verde neón', 'tenis-blancos-verde-neon.png'],
    ['camisetas', 'Camiseta blanca', 'camiseta-blanca.webp'],
    ['busos', 'Sudadera negra', 'sudadera-negra.webp'],
];
$tarjetas = [];
$fotosUsadas = [];

foreach ($productos as $producto) {
    $categoria = 'entrenamiento';
    foreach ($categorias as $clave => $datos) {
        if (preg_match('/' . $datos[2] . '/i', $producto['nombre'])) {
            $categoria = $clave;
            break;
        }
    }
    $fotoProducto = 9;
    foreach ($fotos as $numero => $foto) {
        if ($foto[0] === $categoria) {
            $fotoProducto = $numero;
            if (!in_array($numero, $fotosUsadas, true)) {
                break;
            }
        }
    }
    $fotosUsadas[] = $fotoProducto;
    $tarjetas[] = [$categoria, $producto['nombre'], $fotoProducto + 1, $producto];
}

foreach ($fotos as $numero => $foto) {
    if (!in_array($numero, $fotosUsadas, true)) {
        $tarjetas[] = [$foto[0], $foto[1], $numero + 1, null];
    }
}

usort($tarjetas, function ($primera, $segunda) {
    return $primera[2] <=> $segunda[2];
});

$categoriaActiva = (string) filter_input(INPUT_GET, 'categoria');
$busqueda = trim((string) filter_input(INPUT_GET, 'buscar'));
$tarjetasVisibles = [];

foreach ($tarjetas as $tarjeta) {
    if (($categoriaActiva === '' || $tarjeta[0] === $categoriaActiva)
        && ($busqueda === '' || stripos($tarjeta[1], $busqueda) !== false)) {
        $tarjetasVisibles[] = $tarjeta;
    }
}
$paginas = array_chunk($tarjetasVisibles, 5);

$portadas = [
    ['Ropa', 'deportiva', 'Comodidad, rendimiento y estilo en cada entrenamiento.', 'portada-gimnasio.webp'],
    ['Ropa para', 'entrenar', 'Explora camisetas, pantalonetas y busos deportivos.', 'buso-negro-verde.webp'],
    ['Calzado', 'deportivo', 'Descubre el estilo de nuestra colección deportiva.', 'tenis-blancos-verde-neon.png'],
];
?>
<section id="carruselPortada" class="carousel slide tienda-hero" data-bs-interval="false" aria-label="Colección de ropa deportiva">
    <div class="carousel-indicators">
        <?php foreach ($portadas as $numero => $portada): ?>
            <button type="button" data-bs-target="#carruselPortada" data-bs-slide-to="<?= $numero ?>"
                    class="<?= $numero === 0 ? 'active' : '' ?>" <?= $numero === 0 ? 'aria-current="true"' : '' ?>
                    aria-label="Portada <?= $numero + 1 ?>"></button>
        <?php endforeach; ?>
    </div>
    <div class="carousel-inner">
        <?php foreach ($portadas as $numero => $portada): ?>
            <div class="carousel-item <?= $numero === 0 ? 'active' : '' ?>">
                <div class="diapositiva-tienda <?= $numero === 0 ? 'diapositiva-principal' : '' ?>">
                    <img src="<?= ROPA_BASE ?>/img/<?= $portada[3] ?>" alt="" <?= $numero > 0 ? 'loading="lazy"' : 'fetchpriority="high"' ?>>
                    <div class="hero-contenido">
                        <p class="hero-etiqueta">Colección deportiva</p>
                        <h1 class="hero-titulo"><?= $portada[0] ?> <em><?= $portada[1] ?></em></h1>
                        <p class="hero-descripcion"><?= $portada[2] ?></p>
                        <a class="btn btn-lima" href="#catalogo"><i class="bi bi-cart3 me-1"></i> Explorar colección <i class="bi bi-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carruselPortada" data-bs-slide="prev" aria-label="Portada anterior"><span class="carousel-control-prev-icon" aria-hidden="true"></span></button>
    <button class="carousel-control-next" type="button" data-bs-target="#carruselPortada" data-bs-slide="next" aria-label="Siguiente portada"><span class="carousel-control-next-icon" aria-hidden="true"></span></button>
</section>

<div class="container-fluid ancho-tienda">
    <nav class="row row-cols-2 row-cols-sm-3 row-cols-lg-6 g-3 my-1" aria-label="Categorías">
        <?php foreach ($categorias as $clave => $datos): ?>
            <div class="col">
                <a class="categoria-tienda w-100 text-decoration-none <?= $categoriaActiva === $clave ? 'categoria-activa' : '' ?>"
                   href="<?= ROPA_BASE ?>/?categoria=<?= $clave ?>#catalogo">
                    <i class="bi bi-<?= $datos[1] ?>" aria-hidden="true"></i>
                    <span><?= $datos[0] ?></span>
                </a>
            </div>
        <?php endforeach; ?>
    </nav>

    <section id="catalogo" class="py-4" aria-labelledby="catalogo-titulo">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h2 id="catalogo-titulo" class="titulo-catalogo mb-0">Productos destacados</h2>
            <a class="btn btn-link text-dark text-decoration-none" href="<?= ROPA_BASE ?>/#catalogo">Ver todos <i class="bi bi-arrow-right"></i></a>
        </div>
        <?php if (!$paginas): ?>
            <p class="alert alert-secondary mt-3">No se encontraron productos para esta búsqueda.</p>
        <?php else: ?>
            <div id="carruselProductos" class="carousel slide pb-4" aria-label="Carrusel de productos">
                <div class="carousel-inner">
                    <?php foreach ($paginas as $indice => $pagina): ?>
                        <div class="carousel-item <?= $indice === 0 ? 'active' : '' ?>">
                            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3 mx-4 pb-2">
                                <?php foreach ($pagina as [$categoria, $nombre, $numero, $producto]): ?>
                                    <div class="col">
                                        <article class="card producto-tienda h-100">
                                            <img class="card-img-top" src="<?= ROPA_BASE ?>/img/<?= $fotos[$numero - 1][2] ?>"
                                                 alt="<?= htmlspecialchars($fotos[$numero - 1][1], ENT_QUOTES, 'UTF-8') ?>" loading="lazy" width="400" height="400">
                                            <div class="card-body d-flex flex-column">
                                                <h3 class="h6 fw-bold mb-1"><?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?></h3>
                                                <p class="small text-body-secondary mb-2"><?= $categorias[$categoria][0] ?></p>
                                                <?php if ($producto): ?>
                                                    <p class="fw-bold fs-5 mb-2 mt-auto">$<?= number_format((float) $producto['precio'], 0, ',', '.') ?></p>
                                                    <a class="btn btn-success w-100" href="<?= ROPA_BASE ?>/comprar?producto=<?= (int) $producto['idProducto'] ?>"><i class="bi bi-cart3 me-1"></i> Comprar</a>
                                                <?php else: ?>
                                                    <p class="small text-body-secondary mt-auto mb-0">Imagen de referencia</p>
                                                <?php endif; ?>
                                            </div>
                                        </article>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php if (count($paginas) > 1): ?>
                    <button class="carousel-control-prev flecha-productos" type="button" data-bs-target="#carruselProductos" data-bs-slide="prev" aria-label="Productos anteriores">
                        <i class="bi bi-chevron-left" aria-hidden="true"></i>
                    </button>
                    <button class="carousel-control-next flecha-productos" type="button" data-bs-target="#carruselProductos" data-bs-slide="next" aria-label="Siguientes productos">
                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    </button>
                    <div class="carousel-indicators marcas-catalogo mb-0">
                        <?php foreach ($paginas as $indice => $pagina): ?>
                            <button type="button" data-bs-target="#carruselProductos" data-bs-slide-to="<?= $indice ?>"
                                    class="<?= $indice === 0 ? 'active' : '' ?>" <?= $indice === 0 ? 'aria-current="true"' : '' ?>
                                    aria-label="Página <?= $indice + 1 ?>"></button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php require __DIR__ . '/tienda/pintas.php'; ?>
<?php require __DIR__ . '/tienda/pie.php'; ?>
