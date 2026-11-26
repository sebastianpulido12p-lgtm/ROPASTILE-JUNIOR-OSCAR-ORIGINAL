<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <h1 class="h3 mb-0">Listado de Compras</h1>
    <a class="btn btn-success" href="<?= ROPA_BASE ?>/compras/crear">Crear compra</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th scope="col">ID Compra</th>
                    <th scope="col">Fecha</th>
                    <th scope="col">Proveedor</th>
                    <th scope="col">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($compras as $compraItem): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) ($compraItem['idCompra'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($compraItem['fecha'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($compraItem['proveedor_nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a class="btn btn-outline-primary btn-sm" href="<?= ROPA_BASE ?>/compras/editar?id=<?= htmlspecialchars((string) ($compraItem['idCompra'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                                Editar
                            </a>

                            <form class="d-inline" action="<?= ROPA_BASE ?>/compras/eliminar" method="POST">
                                <input type="hidden" name="id" value="<?= htmlspecialchars((string) ($compraItem['idCompra'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                                <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<h2 class="h5 mt-4 mb-3">Detalle de la compra</h2>

<?php if ($compra): ?>

<div class="card shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th scope="col">ID Compra</th>
                    <th scope="col">Fecha</th>
                    <th scope="col">Proveedor</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?= htmlspecialchars((string) ($compra['idCompra'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($compra['fecha'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($compra['proveedor_nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>


<?php else: ?>

<p class="alert alert-secondary">Compra no encontrada.</p>

<?php endif; ?>
