<h1 class="h3 mb-3">Editar Compra</h1>

<form class="card card-body shadow-sm" action="<?= ROPA_BASE ?>/compras/actualizar" method="POST">

    <input type="hidden" name="id" value="<?= htmlspecialchars((string) ($compra['idCompra'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">

    <div class="mb-3">
        <label for="fecha" class="form-label">Fecha:</label>
        <input class="form-control" id="fecha" type="datetime-local" name="fecha" step="1" value="<?= str_replace(' ', 'T', substr((string) ($compra['fecha'] ?? ''), 0, 19)) ?>" required>
    </div>

    <div class="mb-3">
        <label for="proveedor" class="form-label">ID Proveedor:</label>
        <input class="form-control" id="proveedor" type="number" name="proveedor" value="<?= htmlspecialchars((string) ($compra['idProveedor'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <button type="submit" class="btn btn-success">Actualizar Compra</button>
        <a class="btn btn-outline-secondary" href="<?= ROPA_BASE ?>/compras">Volver al listado</a>
    </div>

</form>
