<h1 class="h3 mb-3">Crear Cliente</h1>

<form class="card card-body shadow-sm" action="<?= ROPA_BASE ?>/clientes/crear" method="POST">

    <div class="mb-3">
        <label for="nombre" class="form-label">Nombre:</label>
        <input class="form-control" id="nombre" type="text" name="nombre" required>
    </div>

    <div class="mb-3">
        <label for="apellido" class="form-label">Apellido:</label>
        <input class="form-control" id="apellido" type="text" name="apellido" required>
    </div>

    <div class="mb-3">
        <label for="documento" class="form-label">Documento:</label>
        <input class="form-control" id="documento" type="text" name="documento" required>
    </div>

    <div class="mb-3">
        <label for="telefono" class="form-label">Teléfono:</label>
        <input class="form-control" id="telefono" type="text" name="telefono" required>
    </div>

    <div class="mb-3">
        <label for="correo" class="form-label">Correo:</label>
        <input class="form-control" id="correo" type="email" name="correo" required>
    </div>

    <div class="mb-3">
        <label for="ciudad" class="form-label">Ciudad:</label>
        <select class="form-select" id="ciudad" name="ciudad" required>
            <option value="">Seleccione una ciudad</option>
            <option value="Bogota">Bogota</option>
            <option value="La Dorada">La Dorada</option>
            <option value="Manizales">Manizales</option>
            <option value="Medellin">Medellin</option>
        </select>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <button type="submit" class="btn btn-success">Guardar Cliente</button>
        <a class="btn btn-outline-secondary" href="<?= ROPA_BASE ?>/clientes">Volver al listado</a>
    </div>

</form>
