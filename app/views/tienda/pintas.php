<link rel="stylesheet" href="<?= ROPA_BASE ?>/css/pintas.css">

<section class="pintas-tienda py-5" id="arma-tu-pinta" aria-labelledby="pintas-titulo">
    <div class="container-fluid ancho-tienda">
        <h2 class="titulo-catalogo mb-4" id="pintas-titulo">Arma tu pinta deportiva</h2>

        <nav class="d-flex flex-wrap gap-2 mb-4" aria-label="Actividades para tu pinta">
            <?php foreach ($pintas as $clave => $opcion): ?>
                <a class="btn pinta-actividad <?= $clave === $actividad ? 'pinta-activa' : '' ?>"
                   href="<?= ROPA_BASE ?>/?actividad=<?= $clave ?>#arma-tu-pinta"
                   <?= $clave === $actividad ? 'aria-current="true"' : '' ?>>
                    <?= $opcion['actividad'] ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="row g-4">
            <div class="col-lg-6">
                <img class="pinta-foto" src="<?= ROPA_BASE ?>/img/<?= $pinta['foto'] ?>"
                     alt="<?= $pinta['titulo'] ?>. Imagen de referencia." loading="lazy"
                     width="1448" height="1086">
            </div>
            <div class="col-lg-6">
                <h3 class="pinta-titulo mb-2"><?= $pinta['titulo'] ?></h3>
                <?php if (!$prendas): ?>
                    <p class="text-body-secondary">Todavía no hay prendas para esta actividad.</p>
                    <a href="<?= ROPA_BASE ?>/#catalogo">Ver productos destacados</a>
                <?php endif; ?>

                <?php foreach ($prendas as $prenda): ?>
                    <?php $productoPinta = $prenda['producto']; ?>
                    <article class="pinta-prenda">
                        <img src="<?= ROPA_BASE ?>/img/<?= $prenda['foto'] ?>" alt="" loading="lazy" width="92" height="92">
                        <div>
                            <h4 class="h6 fw-bold mb-1"><?= htmlspecialchars($productoPinta['nombre'], ENT_QUOTES, 'UTF-8') ?></h4>
                            <p class="pinta-precio mb-0">$<?= number_format((float) $productoPinta['precio'], 0, ',', '.') ?></p>
                        </div>
                        <a class="btn btn-sm pinta-actividad"
                           href="<?= ROPA_BASE ?>/?actividad=<?= $actividad ?>&amp;prenda=<?= (int) $productoPinta['idProducto'] ?>#detalle-pinta"
                           aria-label="Ver producto <?= htmlspecialchars($productoPinta['nombre'], ENT_QUOTES, 'UTF-8') ?>">
                            Ver producto
                        </a>
                    </article>
                <?php endforeach; ?>

                <?php if ($prendaSeleccionada): ?>
                    <div class="pinta-detalle mt-3" id="detalle-pinta">
                        <h4 class="h6 fw-bold"><?= htmlspecialchars($prendaSeleccionada['nombre'], ENT_QUOTES, 'UTF-8') ?></h4>
                        <p><?= htmlspecialchars($prendaSeleccionada['descripcion'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                        <p>Marca: <?= htmlspecialchars($prendaSeleccionada['marca_nombre'], ENT_QUOTES, 'UTF-8') ?></p>
                        <?php if ((int) $prendaSeleccionada['stock'] > 0 && !in_array(strtolower(trim($prendaSeleccionada['estado'])), ['agotado', 'inactivo'], true)): ?>
                            <a class="btn btn-lima" href="<?= ROPA_BASE ?>/comprar?producto=<?= (int) $prendaSeleccionada['idProducto'] ?>">Comprar</a>
                        <?php else: ?>
                            <p class="mb-0">Producto no disponible.</p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <p class="small text-body-secondary mt-3 mb-0">Fotos de referencia.</p>
            </div>
        </div>
    </div>
</section>
