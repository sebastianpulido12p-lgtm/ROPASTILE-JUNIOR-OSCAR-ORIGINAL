<?php

require_once __DIR__ . '/../models/CuentaTienda.php';

class TiendaController
{
    public function inicio()
    {
        $productos = (new Producto())->getAll();
        require __DIR__ . '/../views/tienda/inicio.php';
    }

    public function comprar()
    {
        $id = $this->productoId();

        if (empty($_SESSION['cuenta_tienda'])) {
            header('Location: ' . ROPA_BASE . '/ingresar?producto=' . $id);
            exit;
        }

        $producto = $id > 0 ? (new Producto())->getById($id) : false;

        if (!$producto) {
            http_response_code(404);
        }

        require __DIR__ . '/../views/tienda/comprar.php';
    }

    public function ingresar()
    {
        $this->cuenta(false);
    }

    public function registro()
    {
        $this->cuenta(true);
    }

    public function salir()
    {
        if ($this->tokenValido()) {
            unset($_SESSION['cuenta_tienda'], $_SESSION['tienda_token']);
            session_regenerate_id(true);
        }

        header('Location: ' . ROPA_BASE . '/', true, 303);
        exit;
    }

    private function cuenta(bool $registro)
    {
        $id = $this->productoId();
        $destino = $id > 0 ? '/comprar?producto=' . $id : '/';
        if (!empty($_SESSION['cuenta_tienda'])) {
            header('Location: ' . ROPA_BASE . $destino, true, 303);
            exit;
        }

        $nombre = trim((string) filter_input(INPUT_POST, 'nombre'));
        $correo = strtolower(trim((string) filter_input(INPUT_POST, 'correo')));
        $clave = (string) filter_input(INPUT_POST, 'clave');
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->tokenValido()) {
                $error = 'La sesión del formulario venció. Intenta de nuevo.';
            } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($correo) > 254
                || $clave === '' || strlen($clave) > 72 || strpos($clave, "\0") !== false) {
                $error = 'Revisa el correo y la contraseña.';
            } elseif ($registro && ($nombre === '' || strlen($nombre) > 100 || strlen($clave) < 8)) {
                $error = 'Escribe tu nombre y usa una contraseña de al menos 8 caracteres.';
            } else {
                try {
                    $conexion = (new Database())->connect();
                    if (!$conexion) {
                        throw new RuntimeException('Conexión no disponible.');
                    }

                    $cuentas = new CuentaTienda($conexion);
                    if ($registro) {
                        $cuenta = ['id' => $cuentas->registrar($nombre, $correo, $clave), 'nombre' => $nombre];
                    } else {
                        $cuenta = $cuentas->buscar($correo);
                        if (!$cuenta || !password_verify($clave, $cuenta['clave_hash'])) {
                            $cuenta = false;
                            $error = 'El correo o la contraseña son incorrectos.';
                        }
                    }

                    if ($cuenta) {
                        session_regenerate_id(true);
                        $_SESSION['cuenta_tienda'] = ['id' => $cuenta['id'], 'nombre' => $cuenta['nombre']];
                        unset($_SESSION['tienda_token']);
                        header('Location: ' . ROPA_BASE . $destino, true, 303);
                        exit;
                    }
                } catch (PDOException $e) {
                    $error = $registro && ($e->errorInfo[1] ?? null) === 1062
                        ? 'Ya existe una cuenta con ese correo. Puedes iniciar sesión.'
                        : 'No se pudo acceder a tu cuenta. Revisa la conexión a MySQL.';
                } catch (RuntimeException $e) {
                    $error = 'No se pudo conectar con MySQL.';
                }
            }
        }

        require __DIR__ . '/../views/tienda/cuenta.php';
    }

    private function productoId(): int
    {
        return max(0, (int) filter_input(INPUT_GET, 'producto', FILTER_VALIDATE_INT));
    }

    private function tokenValido(): bool
    {
        $token = filter_input(INPUT_POST, 'token');
        return is_string($token) && hash_equals($_SESSION['tienda_token'], $token);
    }
}
