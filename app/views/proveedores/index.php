<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <h1 class="h3 mb-0">Listado de Proveedores</h1>
    <a class="btn btn-success" href="<?= ROPA_BASE ?>/proveedores/crear">Crear proveedor</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th scope="col">ID Proveedor</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Documento</th>
                    <th scope="col">Teléfono</th>
                    <th scope="col">Correo</th>
                    <th scope="col">Ciudad</th>
                    <th scope="col">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($proveedores as $proveedorItem): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) ($proveedorItem['idProveedor'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($proveedorItem['nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($proveedorItem['documento'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($proveedorItem['telefono'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($proveedorItem['correo'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <?php if ($proveedorItem['ciudad_nombre']): ?>
                                <?= htmlspecialchars((string) ($proveedorItem['ciudad_nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                            <?php else: ?>
                                Sin ciudad
                            <?php endif; ?>
                        </td>
                        <td>
                            <a class="btn btn-outline-primary btn-sm" href="<?= ROPA_BASE ?>/proveedores/editar?id=<?= htmlspecialchars((string) ($proveedorItem['idProveedor'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                                Editar
                            </a>

                            <a class="btn btn-outline-danger btn-sm" href="<?= ROPA_BASE ?>/proveedores/eliminar?id=<?= htmlspecialchars((string) ($proveedorItem['idProveedor'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                               onclick="return confirm('¿Estás seguro de eliminar este proveedor?')">
                                Eliminar
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>


<h2 class="h5 mt-4 mb-3">Detalle del proveedor</h2>

<?php if ($proveedor): ?>

<div class="card shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th scope="col">ID Proveedor</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Documento</th>
                    <th scope="col">Teléfono</th>
                    <th scope="col">Correo</th>
                    <th scope="col">Ciudad</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?= htmlspecialchars((string) ($proveedor['idProveedor'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($proveedor['nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($proveedor['documento'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($proveedor['telefono'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($proveedor['correo'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <?php if ($proveedor['ciudad_nombre']): ?>
                            <?= htmlspecialchars((string) ($proveedor['ciudad_nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                        <?php else: ?>
                            Sin ciudad
                        <?php endif; ?>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>


<?php else: ?>

<p class="alert alert-secondary">Proveedor no encontrado.</p>

<?php endif; ?>
