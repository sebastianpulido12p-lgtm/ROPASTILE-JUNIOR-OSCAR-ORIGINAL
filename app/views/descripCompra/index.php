<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle de Compra</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-body-tertiary">
<main class="container py-4">

<h1 class="h3 mb-3">Lista de Detalles de Compra</h1>

<div class="card shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th scope="col">ID Detalle Compra</th>
                    <th scope="col">ID Compra</th>
                    <th scope="col">ID Producto</th>
                    <th scope="col">Cantidad</th>
                    <th scope="col">Precio Unitario</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($descripCompras as $detalle) { ?>
                <tr>
                    <td><?= htmlspecialchars((string) ($detalle['idDescripCompra'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($detalle['idCompra'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($detalle['idProducto'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($detalle['cantidad'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($detalle['precioUnitario'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<h2 class="h5 mt-4 mb-3">Detalle de Compra</h2>

<?php if ($descripCompra) { ?>

<div class="card shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th scope="col">ID Detalle Compra</th>
                    <th scope="col">ID Compra</th>
                    <th scope="col">ID Producto</th>
                    <th scope="col">Cantidad</th>
                    <th scope="col">Precio Unitario</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?= htmlspecialchars((string) ($descripCompra['idDescripCompra'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($descripCompra['idCompra'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($descripCompra['idProducto'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($descripCompra['cantidad'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($descripCompra['precioUnitario'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>


<?php } ?>

</main>
</body>
</html>
