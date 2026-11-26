<?php
$consulta = $id > 0 ? '?producto=' . $id : '';
$accion = $registro ? '/registro' : '/ingresar';
?>
<section class="card border-0 shadow-sm rounded-4 mx-auto tarjeta-cuenta">
    <div class="card-body p-4 p-md-5">
        <i class="bi bi-person-circle fs-2 text-success" aria-hidden="true"></i>
        <h1 class="h3 mt-2"><?= $registro ? 'Crear cuenta' : 'Iniciar sesión' ?></h1>

        <?php if ($id > 0): ?>
            <p class="text-body-secondary">Usa tu cuenta para continuar con el producto que elegiste.</p>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <p class="alert alert-danger" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form method="POST" action="<?= ROPA_BASE . $accion . $consulta ?>">
            <input type="hidden" name="token" value="<?= $_SESSION['tienda_token'] ?>">

            <?php if ($registro): ?>
                <div class="mb-3">
                    <label class="form-label" for="nombre">Nombre</label>
                    <input class="form-control" id="nombre" name="nombre" autocomplete="name" maxlength="100"
                           value="<?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
            <?php endif; ?>

            <div class="mb-3">
                <label class="form-label" for="correo">Correo</label>
                <input class="form-control" type="email" id="correo" name="correo" autocomplete="email" maxlength="254"
                       value="<?= htmlspecialchars($correo, ENT_QUOTES, 'UTF-8') ?>" required>
            </div>

            <div class="mb-4">
                <label class="form-label" for="clave">Contraseña</label>
                <input class="form-control" type="password" id="clave" name="clave" maxlength="72"
                       autocomplete="<?= $registro ? 'new-password' : 'current-password' ?>"
                       <?= $registro ? 'minlength="8"' : '' ?> required>
            </div>
            <button class="btn btn-success w-100" type="submit"><?= $registro ? 'Registrarme' : 'Entrar' ?></button>
        </form>

        <p class="mt-3 mb-0">
            <?= $registro ? '¿Ya tienes cuenta?' : '¿Todavía no tienes cuenta?' ?>
            <a href="<?= ROPA_BASE . ($registro ? '/ingresar' : '/registro') . $consulta ?>">
                <?= $registro ? 'Inicia sesión' : 'Regístrate' ?>
            </a>
        </p>
    </div>
</section>
