<h1 class="h3 mb-3">Editar Venta</h1>

<form class="card card-body shadow-sm" action="<?= ROPA_BASE ?>/ventas/actualizar" method="POST">

    <input type="hidden" name="id" value="<?= htmlspecialchars((string) ($venta['idVenta'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">

    <div class="mb-3">
        <label for="fecha" class="form-label">Fecha:</label>
        <input class="form-control" id="fecha" type="datetime-local" name="fecha" step="1" value="<?= str_replace(' ', 'T', substr((string) ($venta['fecha'] ?? ''), 0, 19)) ?>" required>
    </div>

    <div class="mb-3">
        <label for="cliente" class="form-label">ID Cliente:</label>
        <input class="form-control" id="cliente" type="number" name="cliente" value="<?= htmlspecialchars((string) ($venta['idCliente'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
    </div>

    <div class="mb-3">
        <label for="tipoPago" class="form-label">ID Tipo de Pago:</label>
        <input class="form-control" id="tipoPago" type="number" name="tipoPago" value="<?= htmlspecialchars((string) ($venta['idTipoPago'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <button type="submit" class="btn btn-success">Actualizar Venta</button>
        <a class="btn btn-outline-secondary" href="<?= ROPA_BASE ?>/ventas">Volver al listado</a>
    </div>

</form>
