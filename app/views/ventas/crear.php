<h1 class="h3 mb-3">Crear Venta</h1>

<form class="card card-body shadow-sm" action="<?= ROPA_BASE ?>/ventas/crear" method="POST">

    <div class="mb-3">
        <label for="fecha" class="form-label">Fecha:</label>
        <input class="form-control" id="fecha" type="datetime-local" name="fecha" required>
    </div>

    <div class="mb-3">
        <label for="cliente" class="form-label">Cliente:</label>
        <input class="form-control" id="cliente" type="text" name="cliente" required>
    </div>

    <div class="mb-3">
        <label for="tipoPago" class="form-label">Tipo de Pago:</label>
        <input class="form-control" id="tipoPago" type="text" name="tipoPago" required>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <button type="submit" class="btn btn-success">Guardar Venta</button>
        <a class="btn btn-outline-secondary" href="<?= ROPA_BASE ?>/ventas">Volver al listado</a>
    </div>

</form>
