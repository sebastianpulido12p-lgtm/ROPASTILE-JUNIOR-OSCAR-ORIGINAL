<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <h1 class="h3 mb-0">Listado de Clientes</h1>
    <a class="btn btn-success" href="<?= ROPA_BASE ?>/clientes/crear">Crear cliente</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th scope="col">ID Cliente</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Apellido</th>
                    <th scope="col">Documento</th>
                    <th scope="col">Teléfono</th>
                    <th scope="col">Correo</th>
                    <th scope="col">Ciudad</th>
                    <th scope="col">Acciones</th>
                </tr>
            </thead>
            <tbody>

            <?php foreach ($clientes as $clienteItem): ?>
                <tr>
                    <td><?= htmlspecialchars((string) ($clienteItem['idCliente'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($clienteItem['nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($clienteItem['apellido'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($clienteItem['documento'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($clienteItem['telefono'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($clienteItem['correo'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <?php if ($clienteItem['ciudad_nombre']): ?>
                            <?= htmlspecialchars((string) ($clienteItem['ciudad_nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                        <?php else: ?>
                            Sin ciudad
                        <?php endif; ?>
                    </td>
                    <td>
                        <a class="btn btn-outline-primary btn-sm" href="<?= ROPA_BASE ?>/clientes/editar?id=<?= htmlspecialchars((string) ($clienteItem['idCliente'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                            Editar
                        </a>

                        <a class="btn btn-outline-danger btn-sm" href="<?= ROPA_BASE ?>/clientes/eliminar?id=<?= htmlspecialchars((string) ($clienteItem['idCliente'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                           onclick="return confirm('¿Estás seguro de eliminar este cliente?')">
                            Eliminar
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>


<h2 class="h5 mt-4 mb-3">Detalle del cliente</h2>

<?php if ($cliente): ?>

<div class="card shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th scope="col">ID Cliente</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Apellido</th>
                    <th scope="col">Documento</th>
                    <th scope="col">Teléfono</th>
                    <th scope="col">Correo</th>
                    <th scope="col">Ciudad</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?= htmlspecialchars((string) ($cliente['idCliente'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($cliente['nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($cliente['apellido'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($cliente['documento'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($cliente['telefono'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($cliente['correo'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <?php if ($cliente['ciudad_nombre']): ?>
                            <?= htmlspecialchars((string) ($cliente['ciudad_nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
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

<p class="alert alert-secondary">Cliente no encontrado.</p>

<?php endif; ?>
