<?php

class CuentaTienda
{
    private $conexion;

    public function __construct(PDO $conexion)
    {
        $this->conexion = $conexion;
        $this->conexion->exec(
            'CREATE TABLE IF NOT EXISTS cuenta_tienda (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                nombre VARCHAR(100) NOT NULL,
                correo VARCHAR(254) NOT NULL UNIQUE,
                clave_hash VARCHAR(255) NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
        );
    }

    public function buscar(string $correo)
    {
        $consulta = $this->conexion->prepare(
            'SELECT id, nombre, clave_hash FROM cuenta_tienda WHERE correo = :correo'
        );
        $consulta->execute(['correo' => $correo]);
        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    public function registrar(string $nombre, string $correo, string $clave): int
    {
        $consulta = $this->conexion->prepare(
            'INSERT INTO cuenta_tienda (nombre, correo, clave_hash) VALUES (:nombre, :correo, :clave)'
        );
        $consulta->execute([
            'nombre' => $nombre,
            'correo' => $correo,
            'clave' => password_hash($clave, PASSWORD_DEFAULT),
        ]);
        return (int) $this->conexion->lastInsertId();
    }
}
