<h1 class="h3 mb-3">Crear Compra</h1>

<form class="card card-body shadow-sm" action="<?= ROPA_BASE ?>/compras/crear" method="POST">

    <div class="mb-3">
        <label for="fecha" class="form-label">Fecha:</label>
        <input class="form-control" id="fecha" type="datetime-local" name="fecha" required>
    </div>

    <div class="mb-3">
        <label for="proveedor" class="form-label">Proveedor:</label>
        <input class="form-control" id="proveedor" type="text" name="proveedor" required>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <button type="submit" class="btn btn-success">Guardar Compra</button>
        <a class="btn btn-outline-secondary" href="<?= ROPA_BASE ?>/compras">Volver al listado</a>
    </div>

</form>
