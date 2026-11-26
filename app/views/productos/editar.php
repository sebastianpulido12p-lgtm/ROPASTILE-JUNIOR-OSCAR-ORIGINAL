<h1 class="h3 mb-3">Actualizando Datos del Producto</h1>

<form class="card card-body shadow-sm" action="<?= ROPA_BASE ?>/productos/actualizar" method="POST">

    <input type="hidden" name="id" value="<?= htmlspecialchars((string) ($producto['idProducto'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">

    <div class="mb-3">
        <label for="nombre" class="form-label">Nombre:</label>
        <input class="form-control" type="text" id="nombre" name="nombre" value="<?= htmlspecialchars((string) ($producto['nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="mb-3">
        <label for="descripcion" class="form-label">Descripción:</label>
        <input class="form-control" type="text" id="descripcion" name="descripcion" value="<?= htmlspecialchars((string) ($producto['descripcion'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="mb-3">
        <label for="precio" class="form-label">Precio:</label>
        <input class="form-control" type="number" id="precio" name="precio" step="0.01" value="<?= htmlspecialchars((string) ($producto['precio'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="mb-3">
        <label for="stock" class="form-label">Stock:</label>
        <input class="form-control" type="number" id="stock" name="stock" value="<?= htmlspecialchars((string) ($producto['stock'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="mb-3">
        <label for="marca" class="form-label">ID de la marca:</label>
        <input class="form-control" type="number" id="marca" name="marca" value="<?= htmlspecialchars((string) ($producto['idMarca'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="mb-3">
        <label for="tipoProducto" class="form-label">ID del tipo de producto:</label>
        <input class="form-control" type="number" id="tipoProducto" name="tipoProducto" value="<?= htmlspecialchars((string) ($producto['idTipoProducto'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="mb-3">
        <label for="estado" class="form-label">Estado:</label>
        <input class="form-control" type="text" id="estado" name="estado" value="<?= htmlspecialchars((string) ($producto['estado'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="d-flex flex-wrap gap-2">
        <button type="submit" class="btn btn-success">Actualizar Producto</button>
        <a class="btn btn-outline-secondary" href="<?= ROPA_BASE ?>/productos">Volver al listado</a>
    </div>

</form>
