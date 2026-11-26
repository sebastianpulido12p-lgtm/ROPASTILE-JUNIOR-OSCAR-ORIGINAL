<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <h1 class="h3 mb-0">Listado de Productos</h1>
    <a class="btn btn-success" href="<?= ROPA_BASE ?>/productos/crear">Crear producto</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th scope="col">ID Producto</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Descripción</th>
                    <th scope="col">Precio</th>
                    <th scope="col">Stock</th>
                    <th scope="col">Marca</th>
                    <th scope="col">Tipo Producto</th>
                    <th scope="col">Estado</th>
                    <th scope="col">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productos as $productoItem): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) ($productoItem['idProducto'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($productoItem['nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($productoItem['descripcion'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($productoItem['precio'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($productoItem['stock'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($productoItem['marca_nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($productoItem['tipo_nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($productoItem['estado'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a class="btn btn-outline-primary btn-sm" href="<?= ROPA_BASE ?>/productos/editar?id=<?= htmlspecialchars((string) ($productoItem['idProducto'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                                Editar
                            </a>

                            <a class="btn btn-outline-danger btn-sm" href="<?= ROPA_BASE ?>/productos/eliminar?id=<?= htmlspecialchars((string) ($productoItem['idProducto'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
               onclick="return confirm('¿Estás seguro de eliminar este producto?')">
                Eliminar
            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<h2 class="h5 mt-4 mb-3">Detalle del producto</h2>

<?php if ($producto): ?>

    <div class="card shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                        <th scope="col">ID Producto</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Descripción</th>
                        <th scope="col">Precio</th>
                        <th scope="col">Stock</th>
                        <th scope="col">Marca</th>
                        <th scope="col">Tipo Producto</th>
                        <th scope="col">Estado</th>
                    </tr>
            </thead>
            <tbody>
                    <tr>
                        <td><?= htmlspecialchars((string) ($producto['idProducto'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($producto['nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($producto['descripcion'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($producto['precio'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($producto['stock'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($producto['marca_nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($producto['tipo_nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($producto['estado'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>

            </tbody>
        </table>
    </div>
</div>


<?php else: ?>

    <p class="alert alert-secondary">Producto no encontrado.</p>

<?php endif; ?>
