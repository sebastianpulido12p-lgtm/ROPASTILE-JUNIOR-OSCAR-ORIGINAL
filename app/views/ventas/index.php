<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <h1 class="h3 mb-0">Listado de Ventas</h1>
    <a class="btn btn-success" href="<?= ROPA_BASE ?>/ventas/crear">Crear venta</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th scope="col">ID Venta</th>
                    <th scope="col">Fecha</th>
                    <th scope="col">Cliente</th>
                    <th scope="col">Tipo de Pago</th>
                    <th scope="col">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ventas as $ventaItem): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) ($ventaItem['idVenta'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($ventaItem['fecha'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($ventaItem['cliente_nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?> <?= htmlspecialchars((string) ($ventaItem['cliente_apellido'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($ventaItem['tipo_pago'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a class="btn btn-outline-primary btn-sm" href="<?= ROPA_BASE ?>/ventas/editar?id=<?= htmlspecialchars((string) ($ventaItem['idVenta'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                                Editar
                            </a>

                            <form class="d-inline" action="<?= ROPA_BASE ?>/ventas/eliminar" method="POST">
                                <input type="hidden" name="id" value="<?= htmlspecialchars((string) ($ventaItem['idVenta'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                                <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<h2 class="h5 mt-4 mb-3">Detalle de la venta</h2>

<?php if ($venta): ?>

<div class="card shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th scope="col">ID Venta</th>
                    <th scope="col">Fecha</th>
                    <th scope="col">Cliente</th>
                    <th scope="col">Tipo de Pago</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?= htmlspecialchars((string) ($venta['idVenta'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($venta['fecha'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($venta['cliente_nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?> <?= htmlspecialchars((string) ($venta['cliente_apellido'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($venta['tipo_pago'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>


<?php else: ?>

<p class="alert alert-secondary">Venta no encontrada.</p>

<?php endif; ?>
