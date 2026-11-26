<h1 class="h3 mb-3">Crear Producto</h1>

<form class="card card-body shadow-sm" action="<?= ROPA_BASE ?>/productos/crear" method="POST">

    <div class="mb-3">
        <label for="nombre" class="form-label">Nombre:</label>
        <input class="form-control" id="nombre" type="text" name="nombre" required>
    </div>

    <div class="mb-3">
        <label for="descripcion" class="form-label">Descripción:</label>
        <input class="form-control" id="descripcion" type="text" name="descripcion">
    </div>

    <div class="mb-3">
        <label for="marca" class="form-label">Marca:</label>
        <input class="form-control" id="marca" type="text" name="marca" required>
    </div>

    <div class="mb-3">
        <label for="tipoProducto" class="form-label">Tipo de Producto:</label>
        <input class="form-control" id="tipoProducto" type="text" name="tipoProducto" required>
    </div>

    <div class="mb-3">
        <label for="estado" class="form-label">Estado:</label>
        <input class="form-control" id="estado" type="text" name="estado" required>
    </div>

    <div class="mb-3">
        <label for="precio" class="form-label">Precio:</label>
        <input class="form-control" id="precio" type="number" name="precio" required>
    </div>

    <div class="mb-3">
        <label for="stock" class="form-label">Stock:</label>
        <input class="form-control" id="stock" type="number" name="stock" required>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <button type="submit" class="btn btn-success">Guardar Producto</button>
        <a class="btn btn-outline-secondary" href="<?= ROPA_BASE ?>/productos">Volver al listado</a>
    </div>

</form>
