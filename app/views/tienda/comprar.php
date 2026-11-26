<section class="card border-0 shadow-sm rounded-4 mx-auto tarjeta-cuenta">
    <div class="card-body p-4">
        <?php if ($producto): ?>
            <h1 class="h3">Producto seleccionado</h1>
            <h2 class="h5"><?= htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8') ?></h2>
            <p class="fw-bold">$<?= number_format((float) $producto['precio'], 0, ',', '.') ?> COP</p>
            <p class="text-body-secondary">Iniciaste sesión. El proceso termina aquí por ahora.</p>
        <?php else: ?>
            <h1 class="h3">Producto no encontrado</h1>
        <?php endif; ?>
        <a class="btn btn-outline-dark" href="<?= ROPA_BASE ?>/#catalogo">Volver a productos</a>
    </div>
</section>
