<h1 class="h3 mb-3">Editar Cliente</h1>

<form class="card card-body shadow-sm" action="<?= ROPA_BASE ?>/clientes/actualizar" method="POST">

    <input type="hidden" name="id" value="<?= htmlspecialchars((string) ($cliente['idCliente'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">

    <div class="mb-3">
        <label for="nombre" class="form-label">Nombre:</label>
        <input class="form-control" id="nombre" type="text" name="nombre" value="<?= htmlspecialchars((string) ($cliente['nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
    </div>

    <div class="mb-3">
        <label for="apellido" class="form-label">Apellido:</label>
        <input class="form-control" id="apellido" type="text" name="apellido" value="<?= htmlspecialchars((string) ($cliente['apellido'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
    </div>

    <div class="mb-3">
        <label for="documento" class="form-label">Documento:</label>
        <input class="form-control" id="documento" type="text" name="documento" value="<?= htmlspecialchars((string) ($cliente['documento'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
    </div>

    <div class="mb-3">
        <label for="telefono" class="form-label">Teléfono:</label>
        <input class="form-control" id="telefono" type="text" name="telefono" value="<?= htmlspecialchars((string) ($cliente['telefono'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
    </div>

    <div class="mb-3">
        <label for="correo" class="form-label">Correo:</label>
        <input class="form-control" id="correo" type="email" name="correo" value="<?= htmlspecialchars((string) ($cliente['correo'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
    </div>

    <div class="mb-3">
        <label for="ciudad" class="form-label">Ciudad:</label>
        <select class="form-select" id="ciudad" name="ciudad" required>
        <option value="2" <?= $cliente['idCiudad'] == 2 ? 'selected' : '' ?>>Bogota</option>
        <option value="1" <?= $cliente['idCiudad'] == 1 ? 'selected' : '' ?>>La Dorada</option>
        <option value="4" <?= $cliente['idCiudad'] == 4 ? 'selected' : '' ?>>Manizales</option>
        <option value="3" <?= $cliente['idCiudad'] == 3 ? 'selected' : '' ?>>Medellin</option>
    </select>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <button type="submit" class="btn btn-success">Actualizar Cliente</button>
        <a class="btn btn-outline-secondary" href="<?= ROPA_BASE ?>/clientes">Volver al listado</a>
    </div>

</form>
